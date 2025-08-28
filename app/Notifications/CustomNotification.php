<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;

/**
 * Custom notification for sending general notifications
 * 
 * This notification class handles sending custom messages
 * with optional links to users through various channels.
 * 
 * @package App\Notifications
 * @author PMT Development Team
 * @version 1.0
 */
class CustomNotification extends Notification
{
    use Queueable;

    /**
     * The notification message
     * 
     * @var string
     */
    public $message;

    /**
     * Optional link to include with the notification
     * 
     * @var string|null
     */
    public $link;

    /**
     * Constructor for CustomNotification
     * 
     * @param string $message The notification message
     * @param string|null $link Optional link to include
     */
    public function __construct($message, $link = null)
    {
        $this->message = $message;
        $this->link = $link;
    }

    /**
     * Get the notification's delivery channels
     * 
     * @param mixed $notifiable The notifiable entity
     * @return array Array of delivery channels
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification
     * 
     * @param mixed $notifiable The notifiable entity
     * @return array Array representation of the notification
     */
    public function toArray($notifiable)
    {
        return [
            'message' => $this->message,
            'link' => $this->link,
        ];
    }
}
