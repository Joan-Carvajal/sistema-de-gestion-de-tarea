<?php

namespace App\Listeners;

use App\Events\TaskCompletedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskCompletionNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TaskCompletedEvent $event): void
    {
         if (!isset($event->task)) {
            return;
        }

        $task = $event->task;

        // Notificar al dueño del proyecto
        // Mail::to($task->project->user->email)->send(new TaskCompleted($task));

        // Verificar si todas las tareas del proyecto están completadas
        $pendingTasks = $task->project->tasks()
            ->where('status', '!=', 'completed')
            ->where('id', '!=', $task->id)
            ->count();

        if ($pendingTasks === 0) {
            // Notificar que el proyecto está completado
            // Mail::to($task->project->user->email)->send(new ProjectCompleted($task->project));
        }
    }
}
