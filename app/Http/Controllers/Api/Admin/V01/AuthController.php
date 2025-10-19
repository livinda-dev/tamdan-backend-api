<?php

namespace App\Http\Controllers\Api\Admin\V01;

use App\Http\Requests\Admin\V01\Auth\AdminLoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(AdminLoginRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->email)->first();

        if (empty($user) || empty($user->password) || !Hash::check($request->password, $user->password)) {
            return $this->returnError(__('Invalid Email or Password, please try again.'), 403);
        }

        $accessToken = $user->createToken($user->email, ['role:admin'])->plainTextToken;

        $this->setCode(200);
        $this->setMessage('Ok');
        $this->setResult('token', $accessToken);
        $this->setResult('user', $user);
        return $this->returnResults();
    }

    public function check(): JsonResponse
    {
        // return user data
        $user = auth('users')->user();
        $this->setCode(200);
        $this->setMessage('Ok');
        $this->setResult('user', $user);
        return $this->returnResults();
    }

    public function logout(): JsonResponse
    {
        auth('users')->user()->tokens()->delete();

        $this->setCode(200);
        $this->setMessage('Logged out successfully');
        return $this->returnResults();
    }


}
