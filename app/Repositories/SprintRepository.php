<?php

namespace App\Repositories;

use App\Models\Sprint;

class SprintRepository
{
    protected $model;

    public function __construct(Sprint $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with('projeto', 'tarefas')->get();
    }

    public function find($id)
    {
        return $this->model->with('projeto', 'tarefas')->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $sprint = $this->find($id);
        if ($sprint) {
            $sprint->update($data);
            return $sprint;
        }
        return null;
    }

    public function delete($id)
    {
        $sprint = $this->find($id);
        if ($sprint) {
            return $sprint->delete();
        }
        return false;
    }
}
