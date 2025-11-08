<?php

namespace App\Http\Controllers;

use App\Services\SprintService;
use App\Http\Requests\StoreSprintRequest;
use App\Http\Requests\UpdateSprintRequest;
use App\Http\Resources\SprintResource;

/**
 * @OA\Tag(
 *     name="Sprints",
 *     description="Endpoints para gerenciar sprints"
 * )
 */
class SprintController extends Controller
{
    protected $service;

    public function __construct(SprintService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *      path="/api/sprints",
     *      operationId="getSprintsList",
     *      tags={"Sprints"},
     *      summary="Lista todas as sprints",
     *      security={{"apiAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Operação bem-sucedida"
     *       )
     *     )
     */
    public function index()
    {
        $sprints = $this->service->getAll();
        return SprintResource::collection($sprints);
    }

    /**
     * @OA\Post(
     *      path="/api/sprints",
     *      operationId="storeSprint",
     *      tags={"Sprints"},
     *      summary="Cria uma nova sprint",
     *      security={{"apiAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nome", "projeto_id"},
     *              @OA\Property(property="nome", type="string", example="Sprint 1"),
     *              @OA\Property(property="projeto_id", type="integer", example=1),
     *              @OA\Property(property="data_inicio", type="string", format="date", example="2025-11-01"),
     *              @OA\Property(property="data_fim", type="string", format="date", example="2025-11-15")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Sprint criada com sucesso"
     *      )
     * )
     */
    public function store(StoreSprintRequest $request)
    {
        $sprint = $this->service->create($request->validated());
        return new SprintResource($sprint);
    }

    /**
     * @OA\Get(
     *      path="/api/sprints/{id}",
     *      operationId="getSprintById",
     *      tags={"Sprints"},
     *      summary="Obtém uma sprint específica",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID da Sprint",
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
        $sprint = $this->service->find($id);
        if ($sprint) {
            return new SprintResource($sprint);
        }
        return response()->json(['message' => 'Sprint não encontrada'], 404);
    }

    /**
     * @OA\Put(
     *      path="/api/sprints/{id}",
     *      operationId="updateSprint",
     *      tags={"Sprints"},
     *      summary="Atualiza uma sprint existente",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID da Sprint",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nome", type="string"),
     *              @OA\Property(property="data_inicio", type="string", format="date"),
     *              @OA\Property(property="data_fim", type="string", format="date")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Sprint atualizada com sucesso"
     *      )
     * )
     */
    public function update(UpdateSprintRequest $request, $id)
    {
        $sprint = $this->service->update($id, $request->validated());
        if ($sprint) {
            return new SprintResource($sprint);
        }
        return response()->json(['message' => 'Sprint não encontrada'], 404);
    }

    /**
     * @OA\Delete(
     *      path="/api/sprints/{id}",
     *      operationId="deleteSprint",
     *      tags={"Sprints"},
     *      summary="Deleta uma sprint",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID da Sprint",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Sprint deletada com sucesso"
     *      )
     * )
     */
    public function destroy($id)
    {
        if ($this->service->delete($id)) {
            return response()->json(['message' => 'Sprint deletada com sucesso']);
        }
        return response()->json(['message' => 'Sprint não encontrada'], 404);
    }
}
