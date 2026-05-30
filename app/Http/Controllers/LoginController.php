<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (!$token = auth('api')->attempt($credentials)) {

        return response()->json([
            'status' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    return response()->json([
        'status' => true,
        'message' => 'Login Successfully',
        'token' => $token,
        'token_type' => 'bearer',
        'user' => auth('api')->user()
    ]);
}
}
