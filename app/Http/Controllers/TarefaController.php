<?php

namespace App\Http\Controllers;

use App\Services\TarefaService;
use App\Http\Requests\StoreTarefaRequest;
use App\Http\Requests\UpdateTarefaRequest;
use App\Http\Resources\TarefaResource;

/**
 * @OA\Tag(
 *     name="Tarefas",
 *     description="Endpoints para gerenciar tarefas"
 * )
 */
class TarefaController extends Controller
{
    protected $service;

    public function __construct(TarefaService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *      path="/api/tarefas",
     *      operationId="getTarefasList",
     *      tags={"Tarefas"},
     *      summary="Lista todas as tarefas",
     *      security={{"apiAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Operação bem-sucedida"
     *       )
     *     )
     */
    public function index()
    {
        $tarefas = $this->service->getAll();
        return TarefaResource::collection($tarefas);
    }

    /**
     * @OA\Post(
     *      path="/api/tarefas",
     *      operationId="storeTarefa",
     *      tags={"Tarefas"},
     *      summary="Cria uma nova tarefa",
     *      security={{"apiAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"titulo", "sprint_id"},
     *              @OA\Property(property="titulo", type="string", example="Implementar login"),
     *              @OA\Property(property="descricao", type="string", example="Criar endpoint de autenticação"),
     *              @OA\Property(property="sprint_id", type="integer", example=1),
     *              @OA\Property(property="status", type="string", enum={"pendente", "em_andamento", "concluida"}, example="pendente")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Tarefa criada com sucesso"
     *      )
     * )
     */
    public function store(StoreTarefaRequest $request)
    {
        $tarefa = $this->service->create($request->validated());
        return new TarefaResource($tarefa);
    }

    /**
     * @OA\Get(
     *      path="/api/tarefas/{id}",
     *      operationId="getTarefaById",
     *      tags={"Tarefas"},
     *      summary="Obtém uma tarefa específica",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID da Tarefa",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Operação bem-sucedida"
     *      )
     * )
     */
    public function show($id)
    {
        $tarefa = $this->service->find($id);
        if ($tarefa) {
            return new TarefaResource($tarefa);
        }
        return response()->json(['message' => 'Tarefa não encontrada'], 404);
    }

    /**
     * @OA\Put(
     *      path="/api/tarefas/{id}",
     *      operationId="updateTarefa",
     *      tags={"Tarefas"},
     *      summary="Atualiza uma tarefa existente",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID da Tarefa",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="titulo", type="string"),
     *              @OA\Property(property="descricao", type="string"),
     *              @OA\Property(property="status", type="string", enum={"pendente", "em_andamento", "concluida"})
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Tarefa atualizada com sucesso"
     *      )
     * )
     */
    public function update(UpdateTarefaRequest $request, $id)
    {
        $tarefa = $this->service->update($id, $request->validated());
        if ($tarefa) {
            return new TarefaResource($tarefa);
        }
        return response()->json(['message' => 'Tarefa não encontrada'], 404);
    }

    /**
     * @OA\Delete(
     *      path="/api/tarefas/{id}",
     *      operationId="deleteTarefa",
     *      tags={"Tarefas"},
     *      summary="Deleta uma tarefa",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID da Tarefa",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Tarefa deletada com sucesso"
     *      )
     * )
     */
    public function destroy($id)
    {
        if ($this->service->delete($id)) {
            return response()->json(['message' => 'Tarefa deletada com sucesso']);
        }
        return response()->json(['message' => 'Tarefa não encontrada'], 404);
    }
}
