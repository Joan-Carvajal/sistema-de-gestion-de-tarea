<?php

namespace App\Repository;

use App\Models\Task;
use App\Repository\Interfaces\TaskRepositoryInterface;


class TaskRepository implements TaskRepositoryInterface{
    
    public function __construct(protected Task $model){}

    public function all(){
        return $this->model->all();
    }
    public function findById($id){
        return $this->model->findOrFail($id);
    }
    public function create(array $data)
    {
        return $this->model->create($data);
    }
    public function update($id, array $data)
    {
        $task = $this->findById($id);
        $task->update($data);
        return $task;
    }
    public function delete($id){
        return $this->model->destroy($id);
    }

    public function getTasksByProjectId($projectId)
    {
        return $this->model->where('project_id', $projectId)->get();
    }
    public function getOverdueTasks()
    {
        return $this->model->overdue()->get();
    }

}