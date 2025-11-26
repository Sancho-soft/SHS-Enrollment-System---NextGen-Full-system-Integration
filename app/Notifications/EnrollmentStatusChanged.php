<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class EnrollmentStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    protected $status;
    protected $enrollmentId;

    /**
     * Create a new notification instance.
     */
    public function __construct($status, $enrollmentId)
    {
        $this->status = $status;
        $this->enrollmentId = $enrollmentId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'message' => "Your enrollment status has been changed to: {$this->status}.",
            'status' => $this->status,
            'enrollment_id' => $this->enrollmentId,
        ];
    }
} 