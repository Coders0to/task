<?php
namespace App\Repositories;
use Illuminate\Support\Facades\Session;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\User;
class UserRepository implements UserRepositoryInterface
{
    public function saveUser($userData){
        $userData->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8'
        ]);

        $user = User::create([
            'name' => $userData->name,
            'email' => $userData->email,
            'password' => bcrypt($userData->password)
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
    }
}