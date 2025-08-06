<?php

namespace App\Repository\Interfaces;

use App\Models\Project;
use Illuminate\Support\Collection;

interface ProjectRepositoryInterface{
    public function all(): Collection;
    public function findById($id): ?Project;
    public function create(array $data): Project;
    public function update($id, array $data): ?Project;
    public function delete($id):bool;
    public function getProjectsWithPendingTasks(): Collection;
}