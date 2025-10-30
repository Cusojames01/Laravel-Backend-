<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\AccountStatusMail;
use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Register user
     */
    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'sex' => 'required',
            'birthdate' => 'required|date',
            'civil_status' => 'required',
            'contact_number' => 'required|numeric|digits:11',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->whereNull('deleted_at'),
            ],
            'address' => 'required|string',
            'password' => 'required|string|min:8|max:20',
            'personal_picture' => 'nullable|file|image|max:2048',
            'valid_id_front' => 'nullable|file|image|max:2048',
            'valid_id_back' => 'nullable|file|image|max:2048',
        ]);

        // ✅ Auto-generate unique User ID
        $userId = $this->generateUserId();

        // ✅ Handle file uploads
        $personalPicPath = $request->file('personal_picture')
            ? $request->file('personal_picture')->store('uploads/pictures', 'public')
            : null;

        $validFrontPath = $request->file('valid_id_front')
            ? $request->file('valid_id_front')->store('uploads/ids', 'public')
            : null;

        $validBackPath = $request->file('valid_id_back')
            ? $request->file('valid_id_back')->store('uploads/ids', 'public')
            : null;

        // ✅ Check for existing soft-deleted user
        $existing = Users::withTrashed()->where('email', $request->email)->first();

        if ($existing) {
            // 🔁 If user is soft deleted (rejected), restore instead of creating new
            if ($existing->trashed()) {
                $existing->restore();
                $existing->update([
                    'fullname' => $request->fullname,
                    'sex' => $request->sex,
                    'birthdate' => $request->birthdate,
                    'civil_status' => $request->civil_status,
                    'contact_number' => $request->contact_number,
                    'address' => $request->address,
                    'password' => Hash::make($request->password),
                    'personal_picture' => $personalPicPath,
                    'valid_id_front' => $validFrontPath,
                    'valid_id_back' => $validBackPath,
                    'status' => 'pending',
                    'role' => 'user',
                ]);

                return response()->json([
                    'message' => 'Re-registration successful! Please wait for approval.',
                    'user' => $existing,
                ], 201);
            }

            // ❌ If email exists and not deleted, reject registration
            return response()->json(['message' => 'Email already used.'], 422);
        }

        // ✅ Create new user record
        $user = Users::create([
            'user_id' => $userId,
            'fullname' => $request->fullname,
            'sex' => $request->sex,
            'birthdate' => $request->birthdate,
            'civil_status' => $request->civil_status,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'personal_picture' => $personalPicPath,
            'valid_id_front' => $validFrontPath,
            'valid_id_back' => $validBackPath,
            'status' => 'pending',
            'role' => 'user',
        ]);

        return response()->json([
            'message' => 'User registered successfully! Please wait for approval.',
            'user' => $user,
        ], 201);
    }

    /**
     * Generate formatted ID like BRGY-ABCDE-2025
     */
    private function generateUserId()
    {
        $random = strtoupper(Str::random(5));
        $year = date('Y');
        return "BRGY-$random-$year";
    }

    /**
     * Login function
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = Users::withTrashed()->where('email', $request->email)->first();

        // ❌ If no user found
        if (!$user) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        // ❌ If rejected and soft deleted
        if ($user->trashed() && $user->status === 'rejected') {
            return response()->json(['message' => 'Your account was rejected. Please re-register.'], 403);
        }

        // ❌ If not approved yet
        if ($user->role !== 'admin' && $user->status !== 'approved') {
            return response()->json(['message' => 'Your account is not yet approved.'], 403);
        }

        // ❌ Invalid password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        // ✅ Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful!',
            'token' => $token,
            'user' => $user,
            'user_id' => $user->user_id,
        ]);
    }
}
