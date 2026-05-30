<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
class RegisterController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function saveUser(Request $request)
    {
        try {
            return $this->userRepository->saveUser($request);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to register user',
                'message' => $e->getMessage()
            ], 500);
        }
    }
   
}
   
   
