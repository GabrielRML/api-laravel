<?php

namespace App\Repositories;

use App\Models\Projeto;

class ProjetoRepository
{
    protected $model;

    public function __construct(Projeto $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->with('users', 'sprints')->get();
    }

    public function find($id)
    {
        return $this->model->with('users', 'sprints')->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $projeto = $this->find($id);
        if ($projeto) {
            $projeto->update($data);
            return $projeto;
        }
        return null;
    }

    public function delete($id)
    {
        $projeto = $this->find($id);
        if ($projeto) {
            return $projeto->delete();
        }
        return false;
    }
}
