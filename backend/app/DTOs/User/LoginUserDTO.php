<?php

namespace App\DTOs\User;

class LoginUserDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
