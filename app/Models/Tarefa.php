<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Tarefa",
 *     type="object",
 *     title="Tarefa",
 *     required={"titulo", "sprint_id"},
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID da tarefa"
 *     ),
 *     @OA\Property(
 *         property="titulo",
 *         type="string",
 *         description="Título da tarefa"
 *     ),
 *     @OA\Property(
 *         property="descricao",
 *         type="string",
 *         description="Descrição da tarefa"
 *     ),
 *     @OA\Property(
 *         property="sprint_id",
 *         type="integer",
 *         description="ID da sprint"
 *     ),
 *     @OA\Property(
 *         property="status",
 *         type="string",
 *         enum={"pendente", "em_andamento", "concluida"},
 *         description="Status da tarefa"
 *     )
 * )
 */
class Tarefa extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'descricao', 'sprint_id', 'status'];

    public function sprint()
    {
        return $this->belongsTo(Sprint::class);
    }
}
