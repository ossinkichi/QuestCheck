<?php

namespace App\DTOs\User;

class UpdateNickDTO
{
    public function __construct(
        public string $id,
        public string $nick,
        public string $password
    ) {}
}
