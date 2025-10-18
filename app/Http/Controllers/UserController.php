<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index(){
        $users = Users::all(); 
        return response()->json($users);
    }
     public function show($id)
    {
        $user = Users::findOrFail($id); 
        return response()->json($user);
    }

  public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    $user= Users::findOrFail($id);
    $user->status = $request->status;
    $user->save();

    return response()->json([
        'message' => 'User status updated successfully',
        'user' => $user
    ]);
}

}
