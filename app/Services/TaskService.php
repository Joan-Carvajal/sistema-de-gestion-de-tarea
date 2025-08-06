<?php

namespace App\Services;

use App\Repository\Interfaces\ProjectRepositoryInterface;
use App\Repository\Interfaces\TaskRepositoryInterface;
use Exception;

class TaskService {
    public function __construct(
        protected TaskRepositoryInterface $taskRepository,
        protected ProjectRepositoryInterface $projectRepository
    ) {}

    public function getAllTasks()
    {
        return $this->taskRepository->all();
    }
    public function getTaskById($id)
    {
        return $this->taskRepository->findById($id);
    }

    public function createTask(array $data)
    {
        $project = $this->projectRepository->findById($data['project_id']);
        if (isset($data['due_date']) && strtotime($data['due_date']) < time() ){
            throw new Exception('Due date must be a future date');
        }
        return $this->taskRepository->create($data);
    }
    public function updateTask($id, array $data){
        $task = $this->taskRepository->findById($id);
        return $this->taskRepository->update($id, $data);
    }
    public function deleteTask($id)
    {
        return $this->taskRepository->delete($id);
    }

    public function getTasksByProject($projectId)
    {

        $this->projectRepository->findById($projectId);

        return $this->taskRepository->getTasksByProjectId($projectId);
    }

    public function getOverdueTasks()
    {
        return $this->taskRepository->getOverdueTasks();
    }
}
