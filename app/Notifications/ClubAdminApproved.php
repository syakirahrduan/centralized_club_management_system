<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ClubAdminApproved extends Notification
{
    use Queueable;

    public function __construct(
        public string $clubName
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Application Approved!',
            'message' => 'Your request to manage ' . $this->clubName .
                ' has been approved. You now have full access to your Club Management dashboard.',
        ];
    }
}