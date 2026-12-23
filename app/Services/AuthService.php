<?php

namespace App\Services;

use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{


    public function register( array $data )
    {
        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function login( array $data )
    {
        $user = User::where('email',  $data['email'])->first();
        if( ! $user || ! Hash::check($data['password'], $user->password)){
            throw ValidationException::withMessages([
                'email' => 'The email or password is incorrect.'
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return ['user' => $user, 'token' => $token];
    }

    public function logout(User $user)
    {
        $token = $user->currentAccessToken();

        $token->delete();
    }
}