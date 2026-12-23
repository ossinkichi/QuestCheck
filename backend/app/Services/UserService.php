<?php

namespace App\Services;

use App\DTOs\User\LoginUserDTO;
use App\DTOs\User\RegisterUserDto;
use App\DTOs\User\UpdateBasicDataUserDto;
use App\DTOs\User\UpdateNickDTO;
use App\DTOs\User\UpdatePasswordDTO;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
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

    public function auth(LoginUserDTO $dto): array
    {
        $user = User::where('email', $dto->email)->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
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
        return User::findOrFail($idUser);
    }

    public function updateBasicInfo(UpdateBasicDataUserDto $dto)
    {
        $user = User::find($dto->id);

        if (empty($user) || !hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'message' => 'Credenciais inválidas'
            ]);
        }

        $user->update([
            'name' => $dto->name,
            'nick' => $dto->nick,
            'email' => $dto->email,
        ]);
        $user->refresh();

        return $user;
    }

    public function passwordAlter(UpdatePasswordDTO $dto)
    {
        $user = User::find($dto->id);

        if (!$user || !Hash::check($dto->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'message' => 'Credenciais inválidas'
            ]);
        }

        if (Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'message' => 'Credenciais inválidas'
            ]);;
        }

        $user->update([
            'password' => $dto->password
        ]);

        return $user;
    }

    public function updateNick(UpdateNickDTO $dto)
    {
        $user = User::find($dto->id);

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'message' => 'Não foi possivel alterar o nick.'
            ]);
        }

        $user->update([
            'nick' => $dto->nick
        ]);

        return $user;
    }
}
