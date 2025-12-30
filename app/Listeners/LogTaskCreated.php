<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Models\TaskLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogTaskCreated implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(TaskCreated $event): void
    {
        TaskLog::create([
            'task_id' => $event->task->id,
            'event_type' => 'TaskCreated',
            'description' => "Task '{$event->task->title}' was created by {$event->task->creator->name}",
        ]);
    }
}

