<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\UpdateBasicDataUserRequest;
use App\Http\Requests\User\UpdateNickRequest;
use App\Http\Requests\User\UserRegisterRequest;
use App\Http\Resources\UserResource;
use App\Http\Requests\User\UpdatePasswordRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Throwable;

class UserController extends Controller
{

    public function login(LoginRequest $req, UserService $service): JsonResponse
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

    public function register(UserRegisterRequest $req, UserService $service): JsonResponse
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

    public function updateDataBasic(UpdateBasicDataUserRequest $req, UserService $service): JsonResponse
    {
        try {
            $payload = $service->updateBasicInfo($req->toDTO());

            if (!$payload) {
                return \response()->json(['message' => 'Usuário não encontrado.'], 404);
            }
            return \response()->json(['message' => 'Dados atualizados com sucesso', 'user' => new UserResource($payload)], 201);
        } catch (Throwable $th) {
            \error_log("Erro ao atualizar dados: {$th->getMessage()}, no arquivo: {$th->getFile()}");

            return \response()->json([
                'message' => 'Erro ao atualizar os dados.',
            ], 500);
        }
    }

    public function updatePassword(UpdatePasswordRequest $req, UserService $service): JsonResponse
    {
        try {
            $payload = $service->passwordAlter($req->toDTO());

            if (!$payload) {
                \response(['message' => 'Usúario não encontrado.'], 404);
            }

            return \response()->json([], 201);
        } catch (Throwable $th) {
            error_log("Não foi possivel atualizar o dado: {$th->getMessage()}. /n Erro no arquivo: {$th->getFile()}");

            return \response()->json([
                'message' => 'Erro ao atualizar os dados.',
            ], 500);
        }
    }

    public function updateNick(UpdateNickRequest $req, UserService $service): JsonResponse
    {
        try {
            $payload = $service->updateNick($req->toDto());

            if (!$payload) {
                return \response()->json(['message' => 'Não foi possivel efetuar a alteração.'], 500);
            }

            return \response()->json([], 201);
        } catch (Throwable $th) {
            \error_log("Houve um erro: {$th->getMessage()}, \n no arquivo: {$th->getFile()}");
            return \response()->json(['message' => 'Não foi possivel efetuar a alteração.'], 500);
        }
    }

    public function show(string $id, UserService $service)
    {
        try {
            $user = $service->show($id);

            return \response()->json([
                'message' => 'Usúario encontrado!',
                'user' => new UserResource($user),
            ], 200);
        } catch (Throwable $th) {
            error_log(
                "Erro ao buscar usuário: {$th->getMessage()}, /n No arquivo {$th->getFile()}"
            );
            return \response()->json([
                'message' => "Erro ao buscar usuário: {$th->getMessage()}",
                'file' => $th->getFile()
            ]);
        }
    }
}
