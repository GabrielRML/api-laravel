<?php

namespace App\Http\Controllers;

use App\Services\ProjetoService;
use App\Http\Requests\StoreProjetoRequest;
use App\Http\Requests\UpdateProjetoRequest;
use App\Http\Resources\ProjetoResource;

/**
 * @OA\Tag(
 *     name="Projetos",
 *     description="Endpoints para gerenciar projetos"
 * )
 */
class ProjetoController extends Controller
{
    protected $service;

    public function __construct(ProjetoService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *      path="/api/projetos",
     *      operationId="getProjetosList",
     *      tags={"Projetos"},
     *      summary="Lista todos os projetos",
     *      description="Retorna uma lista de projetos",
     *      security={{"apiAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Operação bem-sucedida"
     *       )
     *     )
     */
    public function index()
    {
        $projetos = $this->service->getAll();
        return ProjetoResource::collection($projetos);
    }

    /**
     * @OA\Post(
     *      path="/api/projetos",
     *      operationId="storeProjeto",
     *      tags={"Projetos"},
     *      summary="Cria um novo projeto",
     *      description="Cria um novo projeto e o retorna",
     *      security={{"apiAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"nome"},
     *              @OA\Property(property="nome", type="string", example="Sistema de Biblioteca"),
     *              @OA\Property(property="descricao", type="string", example="Sistema para gerenciar bibliotecas")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Projeto criado com sucesso"
     *      )
     * )
     */
    public function store(StoreProjetoRequest $request)
    {
        $projeto = $this->service->create($request->validated());
        return new ProjetoResource($projeto);
    }

    /**
     * @OA\Get(
     *      path="/api/projetos/{id}",
     *      operationId="getProjetoById",
     *      tags={"Projetos"},
     *      summary="Obtém um projeto específico",
     *      description="Retorna os dados de um projeto",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID do Projeto",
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
        $projeto = $this->service->find($id);
        if ($projeto) {
            return new ProjetoResource($projeto);
        }
        return response()->json(['message' => 'Projeto não encontrado'], 404);
    }

    /**
     * @OA\Put(
     *      path="/api/projetos/{id}",
     *      operationId="updateProjeto",
     *      tags={"Projetos"},
     *      summary="Atualiza um projeto existente",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID do Projeto",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="nome", type="string"),
     *              @OA\Property(property="descricao", type="string")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Projeto atualizado com sucesso"
     *      )
     * )
     */
    public function update(UpdateProjetoRequest $request, $id)
    {
        $projeto = $this->service->update($id, $request->validated());
        if ($projeto) {
            return new ProjetoResource($projeto);
        }
        return response()->json(['message' => 'Projeto não encontrado'], 404);
    }

    /**
     * @OA\Delete(
     *      path="/api/projetos/{id}",
     *      operationId="deleteProjeto",
     *      tags={"Projetos"},
     *      summary="Deleta um projeto",
     *      security={{"apiAuth":{}}},
     *      @OA\Parameter(
     *          name="id",
     *          description="ID do Projeto",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Projeto deletado com sucesso"
     *      )
     * )
     */
    public function destroy($id)
    {
        if ($this->service->delete($id)) {
            return response()->json(['message' => 'Projeto deletado com sucesso']);
        }
        return response()->json(['message' => 'Projeto não encontrado'], 404);
    }
}
