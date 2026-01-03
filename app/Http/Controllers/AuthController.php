<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     // --------- Sign in -----------

    public function login(Request $request)
{
    
    $inputs = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'min:4'],
    ]);

    $user = User::where('email', $inputs['email'])->first();

    if (!$user || !Hash::check($inputs['password'], $user->password)) {
        return response()->json([
            'message' => 'Wrong email or password'
        ], 401);
    }

    $user->tokens()->delete();
    $token = $user->createToken('token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type'   => 'Bearer',
        'user'         => $user
    ]);

}



// ---------- Sign Up -------------

 public function register(Request $request)
    {
        $inputs = $request->validate([
           
            'username' => ['required'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:4'],
        ]);
       
       

         $user = User::create([
            'username' => $inputs['username'],
            'email'    => $inputs['email'],
            'password' => Hash::make($inputs['password']),
        ]);

        // dd($inputs);
        // dd($user);

        
        return response()->json([
            'message' => 'Sign up completed',
            'user'=> $user
        ],201);
        
        }


// ---------- Log out -------------
        
public function logout(Request $request)
{
     $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'You logged out'
    ]);
}




// ---------- Edit profile -------------

// ---------- Edit Profile -------------
public function editProfile(Request $request)
{
    $user = $request->user(); 

 
    $inputs = $request->validate([
        'username' => ['sometimes', 'string', 'max:255'],
        'email'    => ['sometimes', 'email', 'unique:users,email,' . $user->id],
        'password' => ['sometimes', 'min:4'],
    ]);

    
    if(isset($inputs['username'])){
        $user->username = $inputs['username'];
    }

    if(isset($inputs['email'])){
        $user->email = $inputs['email'];
    }

    if(isset($inputs['password'])){
        $user->password = Hash::make($inputs['password']);
    }

    $user->save(); 

    return response()->json([
        'message' => 'Profile updated successfully',
        'user' => $user
    ],401);
}


}
