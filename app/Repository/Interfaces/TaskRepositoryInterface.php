<?php

namespace App\Repository\Interfaces;

interface TaskRepositoryInterface{
    public function all();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getTasksByProjectId($projectId);
    public function getOverdueTasks();
}