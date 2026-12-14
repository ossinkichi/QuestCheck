<?php

namespace App\DTOs\User;

class RegisterUserDto
{
    public function __construct(
        public string $name,
        public string|null $nick,
        public string $email,
        public string $password,
        public string $password_confirmation
    ) {}
}
