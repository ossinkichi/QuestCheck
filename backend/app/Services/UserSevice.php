<?php

namespace App\Services;

use App\DTOs\User\RegisterUserDto;
use App\Models\User;

class UserSevice
{
    public function create(RegisterUserDto $user)
    {
        return User::create([
            'name' => $user->name,
            'nick' => $user->nick,
            'email' => $user->email,
            'password' => $user->password,
        ]);
    }
}
