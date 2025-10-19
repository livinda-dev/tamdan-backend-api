<?php

namespace App\Http\Controllers\Api\Backend\V01;

use App\Exceptions\BusinessException;
use App\Http\Requests\Backend\V01\Auth\OwnerLoginRequest;
use App\Http\Requests\Backend\V01\Auth\OwnerRegisterRequest;
use App\Http\Resources\Backend\V01\Auth\OwnerUserDetailResource;
use App\Http\Resources\Backend\V01\Auth\OwnerUserRegisterResource;
use App\Service\Backend\V01\OwnerUserAuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    private OwnerUserAuthService $ownerUserAuthService;

    public function __construct(OwnerUserAuthService $ownerUserAuthService)
    {
        parent::__construct();
        $this->ownerUserAuthService = $ownerUserAuthService;
    }

    public function login(OwnerLoginRequest $request): JsonResponse
    {
        $data = $this->ownerUserAuthService->login($request);
        if (empty($data)) {
            return $this->returnError(__('Sorry, we could not find your account'), 400);
        }

        $this->setCode(200);
        $this->setMessage('Login successful');
        $this->setResult('access_token', $data['access_token']);
        $this->setResult('user', $data['user']);
        return $this->returnResults();
    }

    public function logout(): JsonResponse
    {
        auth('owner_users')->user()->tokens()->delete();

        $this->setCode(200);
        $this->setMessage('Ok');
        return $this->returnResults();
    }

    public function profile(): JsonResponse
    {
        $user = auth('owner_users')->user();

        $this->setCode(200);
        $this->setMessage('Ok');
        $this->setResult('user', OwnerUserDetailResource::make($user));
        return $this->returnResults();
    }

    public function check(): JsonResponse
    {
        $this->setCode(200);
        $this->setMessage('Ok');
        $this->setResult('user', OwnerUserDetailResource::make(auth('owner_users')->user()));
        return $this->returnResults();
    }

    /**
     * @throws BusinessException
     */
    public function register(OwnerRegisterRequest $request): JsonResponse
    {
        $owner = $this->ownerUserAuthService->register($request);

        $this->setCode(200);
        $this->setMessage('Register successful');
        $this->setResult('user', OwnerUserRegisterResource::make($owner));
        return $this->returnResults();
    }
}
