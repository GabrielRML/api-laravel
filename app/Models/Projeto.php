<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Projeto",
 *     type="object",
 *     title="Projeto",
 *     required={"nome"},
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID do projeto"
 *     ),
 *     @OA\Property(
 *         property="nome",
 *         type="string",
 *         description="Nome do projeto"
 *     ),
 *     @OA\Property(
 *         property="descricao",
 *         type="string",
 *         description="Descrição do projeto"
 *     )
 * )
 */
class Projeto extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'descricao'];

    public function sprints()
    {
        return $this->hasMany(Sprint::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'projeto_user');
    }
}
