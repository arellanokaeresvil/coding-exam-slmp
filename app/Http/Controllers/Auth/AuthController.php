<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\User\UserRequest;
use App\Services\Auth\AuthServiceInterface;
use App\Services\Utils\ResponseServiceInterface;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $authService;
    private $responseService;

    public function __construct(AuthServiceInterface $authService, ResponseServiceInterface $responseService){
        $this->authService = $authService;
        $this->responseService = $responseService;
    }

     public function login(LoginRequest $request)
    {
        $token = $this->authService->login($request->validated());
        return $this->responseService->resolveResponse("Login successful", $token);
    }

    public function authUser()
    {
        $user =  Auth::user();
        return $this->responseService->resolveResponse('Auth User', $user);
    }

      public function register(UserRequest $request)
    {

        $result = $this->authService->register($request->validated());

        if(!is_string($result)) {
            return $this->responseService->storeResponse("User", $result);
        }else {
            return $this->responseService->rejectResponse($result, []);
        }

    }

    public function logout()
    {
        $user = Auth::user();

        $user->currentAccessToken()->delete(); 

        return $this->responseService->resolveResponse("Logout Successful", null);
    }
}
