<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Sprint",
 *     type="object",
 *     title="Sprint",
 *     required={"nome", "projeto_id"},
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID da sprint"
 *     ),
 *     @OA\Property(
 *         property="nome",
 *         type="string",
 *         description="Nome da sprint"
 *     ),
 *     @OA\Property(
 *         property="projeto_id",
 *         type="integer",
 *         description="ID do projeto"
 *     ),
 *     @OA\Property(
 *         property="data_inicio",
 *         type="string",
 *         format="date",
 *         description="Data de início da sprint"
 *     ),
 *     @OA\Property(
 *         property="data_fim",
 *         type="string",
 *         format="date",
 *         description="Data de fim da sprint"
 *     )
 * )
 */
class Sprint extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'projeto_id', 'data_inicio', 'data_fim'];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function projeto()
    {
        return $this->belongsTo(Projeto::class);
    }

    public function tarefas()
    {
        return $this->hasMany(Tarefa::class);
    }
}
