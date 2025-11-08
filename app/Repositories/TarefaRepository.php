<?php

namespace App\Repositories;

use App\Models\Tarefa;

class TarefaRepository
{
    protected $model;

    public function __construct(Tarefa $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with('sprint')->get();
    }

    public function find($id)
    {
        return $this->model->with('sprint')->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $tarefa = $this->find($id);
        if ($tarefa) {
            $tarefa->update($data);
            return $tarefa;
        }
        return null;
    }

    public function delete($id)
    {
        $tarefa = $this->find($id);
        if ($tarefa) {
            return $tarefa->delete();
        }
        return false;
    }
}
