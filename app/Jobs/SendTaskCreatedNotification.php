<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTaskCreatedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Task $task
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = $this->task->creator;

        // Log the notification (since email setup might not be configured)
        Log::info("Task Created Notification: Task '{$this->task->title}' created by {$user->name} ({$user->email})");

        // In a real application, you would send an email here
        // Mail::to($user->email)->send(new TaskCreatedMail($this->task));
    }
}

