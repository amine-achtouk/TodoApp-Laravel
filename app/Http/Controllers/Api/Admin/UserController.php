<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IndexUserRequest;
use App\Http\Resources\Admin\UserResource;
use App\Models\User;
use App\Services\Admin\UserService;

class UserController extends Controller
{

    public function __construct( private UserService $user_service) {}


    public function index(IndexUserRequest $indexUserRequest){
        return UserResource::collection(
            $this->user_service->getAllUser($indexUserRequest->validated())
        );
    }

    public function show(User $user)
    {
        return new UserResource($this->user_service->getOneUser($user));
    }
}
