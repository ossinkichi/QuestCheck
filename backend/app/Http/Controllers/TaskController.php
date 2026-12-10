<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\QuestResource;
use App\Models\Task;
use Illuminate\Support\Facades\Validator;

class taskController extends Controller
{

    public function index(int $id): JsonResponse
    {
        $task = Task::where('user_id', $id)->get();

        return $task->whenEmpty(function () {
            return \response()->json(['message' => 'Nenhuma tarefa encontrada!'], 404);
        }, function ($task) {
            return \response()->json([
                'message' => 'Tarefas encontradas!',
                'data' => \array_map(fn($task) => new QuestResource($task), $task->all())
            ], 200);
        });
    }

    public function create(Request $req): JsonResponse
    {
        $form = Validator::make($req->all(), [
            'creator' => 'required|exists:users,id',
            'title' => 'string|required|min:5',
            'description' => 'string|optional',
            'repeat' => 'boolean|optional',
            'period' => 'string|optional'
        ]);

        if ($form->fails()) {
            return \response()->json($form->errors(), 422);
        }

        $task = Task::create([
            'creator' => $req->user,
            'title' => $req->title,
            'description' => $req->description,
        ]);

        if (!$task) {
            return \response()->json(['message' => 'Não foi possivel criar a tarefa'], 422);
        }

        return \response()->json([], 201);
    }

    public function update(Request $req): JsonResponse
    {
        $form = Validator::make($req->all(), [
            'quest' => 'integer|required|exists:quests,id',
            'user' => 'integer|required|exists:quests,user_id',
            'description' => 'string|required',
        ]);

        if ($form->fails()) {
            return \response()->json($form->errors(), 422);
        }

        $payload = Task::where('user_id', $req->user)->where('id', $req->quest)->update([
            'description' => $req->description,
        ]);

        if (!$payload) {
            return \response()->json(['message' => 'Não foi possivel atualizar os dados da tarefa'], 401);
        }
        return \response()->json([], 201);
    }

    public function show(int $user, int $task): JsonResponse
    {
        $payload = Task::where('user_id', $user)->findOrFail($task);

        return \response()->json(['message' => 'Tarefa encontrada!', 'data' => new QuestResource($payload)], 200);
    }

    public function check(int $user, int $task): JsonResponse
    {
        $payload = Task::where('user_id', $user)->where('id', $task)->where('failed_at', null)->update([
            'completed_at' => \date('Y/m/d H:i:s')
        ]);

        if (!$payload) {
            return \response()->json(['message' => 'Não foi possivel concluir a tarefa'], 422);
        }
        return \response()->json([], 201);
    }

    public function failed(int $user, int $task): JsonResponse
    {
        $payload = Task::where('id', $task)->where('user_id', $user)->where('completed_at', null)->update([
            'failed_at' => \date('Y/m/d H:i:s')
        ]);

        if (!$payload) {
            return \response()->json(['message' => 'Não foi possivel falhar na tarefa'], 422);
        }
        return \response()->json([], 201);
    }
}
