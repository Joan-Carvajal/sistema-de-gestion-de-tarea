<?php

namespace App\Observers;

use App\Models\Task;

class TaskObserver
{

    public function created(Task $task): void
    {
         activity()
            ->performedOn($task)
            ->withProperties(['status' => $task->status])
            ->log('Task created');
    }


    public function updated(Task $task): void
    {
       if ($task->isDirty('status')) {
            activity()
                ->performedOn($task)
                ->withProperties([
                    'old_status' => $task->getOriginal('status'),
                    'new_status' => $task->status,
                ])
                ->log('Task status changed');
            }
    }


    public function deleted(Task $task): void
    {
        activity()
            ->performedOn($task)
            ->log('Task deleted');
    }


    public function restored(Task $task): void
    {
        //
    }


    public function forceDeleted(Task $task): void
    {
        //
    }
}
