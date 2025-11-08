<?php

namespace Database\Factories;

use App\Models\Sprint;
use App\Models\Projeto;
use Illuminate\Database\Eloquent\Factories\Factory;

class SprintFactory extends Factory
{
    protected $model = Sprint::class;

    public function definition()
    {
        $dataInicio = $this->faker->dateTimeBetween('-1 month', 'now');
        $dataFim = $this->faker->dateTimeBetween($dataInicio, '+2 weeks');
        
        return [
            'nome' => 'Sprint ' . $this->faker->numberBetween(1, 20),
            'projeto_id' => Projeto::factory(),
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
        ];
    }
}
