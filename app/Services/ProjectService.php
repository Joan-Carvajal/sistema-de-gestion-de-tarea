<?php

namespace App\Services;

use App\Repository\Interfaces\ProjectRepositoryInterface;
use Exception;

class ProjectService
{

    public function __construct(protected ProjectRepositoryInterface $projectRepository) {}

    public function getAllProjects()
    {
        return $this->projectRepository->all();
    }

    public function getProjectById($id)
    {
        return $this->projectRepository->findById($id);
    }

    public function createProject(array $data)
    {
        if (empty($data['name'])) {
            throw new Exception('Project name is required');
        }
        return $this->projectRepository->create($data);
    }

    public function updateProject($id, array $data)
    {
        $project = $this->projectRepository->findById($id);
        if (!$project) {
            throw new Exception('Project not found');
        }
        return $this->projectRepository->update($id, $data);
    }

    public function deleteProject($id)
    {
        $project = $this->projectRepository->findById($id);
        if ($project->tasks()->where('status', '!=', 'completed')->count() > 0) {
            throw new Exception('Cannot delete project with associated tasks');
        }
        return $this->projectRepository->delete($id);
    }

    public function getProjectsWithPendingTasks()
    {
        return $this->projectRepository->getProjectsWithPendingTasks();
    }
}
