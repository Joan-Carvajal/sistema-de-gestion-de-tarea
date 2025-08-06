<?php

namespace App\Repository;

use App\Models\Project;
use App\Repository\Interfaces\ProjectRepositoryInterface;
use Illuminate\Support\Collection;

class ProjectRepository implements ProjectRepositoryInterface {
    public function __construct(protected Project $model){ }

    public function all(): Collection {
       return $this->model->all();
    }

    public function findById($id): ?Project {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Project {
      return $this->model->create($data);
    }

    public function update($id, array $data): ?Project {
            $project = $this->findById($id);
            $project->update($data);
            return $project;
    }

    public function delete($id): bool {
        return $this->model->destroy($id);
    }

    public function getProjectsWithPendingTasks(): Collection {
       return $this->model->whereHas('tasks', function($query){
        $query->where('status', '!=', 'completed');        
       })->with('tasks')->get();
    }


}