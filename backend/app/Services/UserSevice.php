<?php

namespace App\Services;

use App\DTOs\User\LoginUserDTO;
use App\DTOs\User\RegisterUserDto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserSevice
{
    public function create(RegisterUserDto $dto)
    {
        return DB::transaction(function () use ($dto) {
            $user = User::create([
                'name' => $dto->name,
                'nick' => $dto->nick,
                'email' => $dto->email,
                'password' => Hash::make($dto->password),
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token
            ];
        });
    }

    public function auth(LoginUserDTO $credentials): array
    {
        $user = User::where('email', $credentials->email)->first();

        if (!$user || !Hash::check($credentials->password, $user->password)) {
            throw ValidationException::withMessages([
                'message' => 'Credenciais inválidas'
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function show(string $idUser)
    {
        return User::firstOrFail($idUser);
    }
}
