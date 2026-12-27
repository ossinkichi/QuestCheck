<?php

namespace App\DTOs;

use function PHPUnit\Framework\isNull;

class CreateTaskDTO
{
    public function __construct(
        public string $title,
        public string|null $description,
        public string $creator,
        public bool|null $repeat,
        public string|null $period,
    ) {
        if (isNull($this->repeat)) {
            $this->repeat = false;
        }
    }
}
