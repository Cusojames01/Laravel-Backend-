<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountStatusMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /** 
     * Get all users (including soft-deleted)
     */
    public function index()
    {
        // ✅ include soft-deleted users para makita pa rin sa UI
        $users = Users::withTrashed()->get();
        return response()->json($users);
    }

    /**
     * Get single user by user_id
     */
    public function show($user_id)
    {
        $user = Users::withTrashed()->where('user_id', $user_id)->firstOrFail();
        return response()->json($user);
    }

    /**
     * Update user status (approved/rejected) and send email notification
     */
    public function updateStatus(Request $request, $user_id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $user = Users::withTrashed()->where('user_id', $user_id)->firstOrFail();

        // ❌ Prevent approving a previously rejected user
        if ($user->trashed() && $request->status === 'approved') {
            return response()->json([
                'message' => 'This user was previously rejected and cannot be approved again.',
            ], 403);
        }

        $user->status = $request->status;
        $user->save();

        try {
            // ✅ Send email notification
            Mail::to($user->email)->send(new AccountStatusMail($user->fullname, $user->status));
            Log::info("✅ Email sent to {$user->email} for status {$user->status}");
        } catch (\Exception $e) {
            Log::error('❌ Mail sending failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to send email notification.'], 500);
        }

        // ✅ Soft delete only if rejected
        if ($user->status === 'rejected' && !$user->trashed()) {
            $user->delete();
            Log::info("🗑️ User {$user->email} soft deleted after rejection.");
        }

        return response()->json([
            'message' => 'User status updated successfully.',
            'user' => $user
        ]);
    }

    /**
     * Update user personal information (excluding images)
     */
    public function update(Request $request, $user_id)
    {
        // ✅ Include soft deleted users para hindi mag-error
        $user = Users::withTrashed()->where('user_id', $user_id)->firstOrFail();

        // ✅ Validation rules
        $request->validate([
            'fullname' => 'required|string|max:255',
            'sex' => 'nullable|in:male,female,other',
            'birthdate' => 'nullable|date',
            'civil_status' => 'nullable|in:single,married,widowed,divorced',
            'contact_number' => 'nullable|string|max:20',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->ignore($user->user_id, 'user_id')
                    ->whereNull('deleted_at'),
            ],
            'address' => 'nullable|string|max:255',
        ]);

        try {
            // ✅ Update user details
            $user->update([
                'fullname' => $request->fullname,
                'sex' => $request->sex,
                'birthdate' => $request->birthdate,
                'civil_status' => $request->civil_status,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'address' => $request->address,
            ]);

            Log::info("✅ User {$user->user_id} updated successfully.");

            return response()->json([
                'message' => 'User updated successfully.',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            Log::error('❌ User update failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to update user data.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
