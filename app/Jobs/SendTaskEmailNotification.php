<?php
namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskCreatedMail;


class SendTaskEmailNotification implements ShouldQueue
{
    use Queueable;
    public $task;

    /**
     * Create a new job instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = $this->task->user;
        Mail::to($user->email)->send(new TaskCreatedMail($this->task));
    }
}
