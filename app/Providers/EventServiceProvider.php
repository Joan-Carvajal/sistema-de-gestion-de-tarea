<?php

namespace App\Providers;

use App\Events\TaskCompletedEvent;
use App\Listeners\SendTaskCompletionNotification;
use App\Models\Project;
use App\Models\Task;
use App\Observers\ProjectObserver;
use App\Observers\TaskObserver;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
/**
 * The event listener mappings for the application.
 *
 * @var array
 */
protected $listen = [
    TaskCompletedEvent::class => [
        SendTaskCompletionNotification::class,
    ],
];

public function register(): void
{
    // Register any application services.
}

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Task::observe(TaskObserver::class);
        Project::observe(ProjectObserver::class);
    }
}
