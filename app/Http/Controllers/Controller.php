<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="API de Gerenciamento de Projetos e Sprints",
 *      description="API desenvolvida como parte de um projeto de pós-graduação, utilizando o framework Laravel. O objetivo é gerenciar projetos, sprints e tarefas em um modelo ágil."
 * )
 * @OA\SecurityScheme(
 *     type="http",
 *     description="Login com email e senha para obter o token de acesso",
 *     name="Token based Based",
 *     in="header",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     securityScheme="apiAuth",
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
