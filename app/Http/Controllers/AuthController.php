<?php



namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;



class AuthController extends Controller
{
   public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'sex' => 'required',
            'birthdate' => 'required|date',
            'civil_status' => 'required',
            'contact_number' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'address' => 'required|string',
            'password' => 'required|string|max:50',
            'personal_picture' => 'nullable|file|image|max:2048',
            'valid_id_front' => 'nullable|file|image|max:2048',
            'valid_id_back' => 'nullable|file|image|max:2048',
              'status' => 'pending',
        ]);

        // File upload handling
        $personalPicPath = $request->file('personal_picture') 
            ? $request->file('personal_picture')->store('uploads/pictures', 'public')
            : null;

        $validFrontPath = $request->file('valid_id_front') 
            ? $request->file('valid_id_front')->store('uploads/ids', 'public')
            : null;

        $validBackPath = $request->file('valid_id_back') 
            ? $request->file('valid_id_back')->store('uploads/ids', 'public')
            : null;

        // Save user
        $user = Users::create([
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
        ]);

        return response()->json([
            'message' => 'User registered successfully!',
            'user' => $user ], 201);
    }

public function login(Request $request)
{
    // 1️⃣ Validate input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 2️⃣ Check user existence
    $user = Users::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['message' => 'User not found.'], 404);
    }

    // 3️⃣ Validate password
    if (!Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Incorrect password.'], 401);
    }

    // 4️⃣ Check status if role = user
    if ($user->role === 'user') {
        if ($user->status === 'pending') {
            return response()->json(['message' => 'Your account is pending approval.'], 403);
        }

        if ($user->status === 'rejected') {
            return response()->json(['message' => 'Your account has been rejected.'], 403);
        }
    }

    // 5️⃣ Generate token
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful!',
        'user' => $user,
        'token' => $token,
          'role' => $user->role
    ], 200);
}

}
