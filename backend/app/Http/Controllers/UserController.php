<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Http\Requests\user\LoginRequest;
use App\Http\Requests\user\UserRegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\UserSevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Throwable;

class UserController extends Controller
{

    public function login(LoginRequest $req, UserSevice $service)
    {
        $user = $service->auth($req->toDTO());

        return \response()->json([
            'message' => 'Logado com sucesso!',
            'data' => [
                'user' => new UserResource($user['user']),
                'token' => $user['token']
            ]
        ], 200);
    }

    public function register(UserRegisterRequest $req, UserSevice $service): JsonResponse
    {
        try {
            $data = $service->create($req->toDto());

            return \response()->json([
                'user' => new UserResource($data['user']),
                'token' => $data['token']
            ], 201);
        } catch (\Throwable $th) {
            return \response()->json([
                'message' => 'Erro ao cadastrar usuário: ' . $th->getMessage(),
                'file' => $th->getFile()
            ]);
        }
    }

    public function update(Request $req)
    {
        $form = Validator::make($req->all(), [
            'id' => 'integer|required|exists:users,id',
            'name' => 'string|required|min:3',
            'email' => [
                'required',
                'string',
                'email',
                Rule::unique('users', 'email')->ignore($req->id),
            ]
        ]);

        if ($form->fails()) {
            return \response()->json($form->errors(), 422);
        }

        $user = User::where('id', $req->id)->update([
            'name' => $req->name,
            'email' => $req->email
        ]);

        if (!$user) {
            return \response()->json(['message' => 'Erro ao atualizar os dados do usuário'], 500);
        }

        return \response()->json([], 201);
    }

    public function show(string $id, UserSevice $service)
    {
        try {
            $user = $service->show($id);

            return \response()->json([
                'message' => 'Usúario encontrado!',
                'data' => new UserResource($user),
            ], 200);
        } catch (Throwable $th) {
            return \response()->json([
                'message' => "Erro ao buscar usuário: {$th->getMessage()}",
                'file' => $th->getFile()
            ]);
        }
    }
}
