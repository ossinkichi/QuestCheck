<?php

namespace App\DTOs\User;

class UpdateBasicDataUserDto
{
    public function __construct(
        public string $id,
        public string $name,
        public null|string $nick,
        public string $email,
        public string $password
    ) {}
}
