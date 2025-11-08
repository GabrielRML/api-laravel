<?php

namespace Database\Factories;

use App\Models\Tarefa;
use App\Models\Sprint;
use Illuminate\Database\Eloquent\Factories\Factory;

class TarefaFactory extends Factory
{
    protected $model = Tarefa::class;

    public function definition()
    {
        return [
            'titulo' => $this->faker->sentence(4),
            'descricao' => $this->faker->paragraph(),
            'sprint_id' => Sprint::factory(),
            'status' => $this->faker->randomElement(['pendente', 'em_andamento', 'concluida']),
        ];
    }
}
