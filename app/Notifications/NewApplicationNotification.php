<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class NewApplicationNotification extends Notification
{
    protected $application;

    public function __construct($application)
    {
        $this->application = $application;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'job_id' => $this->application->job->id,
            'job_title' => $this->application->job->title,
            'message' => 'New application received'
        ];
    }
}