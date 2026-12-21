<?php

namespace App\DTOs\User;

class UpdatePasswordDTO
{
    public function __construct(
        public string $id,
        public string $current_password,
        public string $password
    ) {}
}
