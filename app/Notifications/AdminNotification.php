<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

/**
 * Admin notification for sending notifications to administrators
 * 
 * This notification class handles sending notifications to admin users
 * through database and broadcast channels with rich content support.
 * 
 * @package App\Notifications
 * @author PMT Development Team
 * @version 1.0
 */
class AdminNotification extends Notification
{
    use Queueable;

    /**
     * The notification title
     * 
     * @var string
     */
    public $title;

    /**
     * The notification description
     * 
     * @var string
     */
    public $description;

    /**
     * The receiver ID for targeted notifications
     * 
     * @var string|null
     */
    public $receiver_id;

    /**
     * The notification type for categorization
     * 
     * @var string|null
     */
    public $type;

    /**
     * Optional link to include with the notification
     * 
     * @var string|null
     */
    public $link;

    /**
     * Constructor for AdminNotification
     * 
     * @param string $title The notification title
     * @param string $description The notification description
     * @param string|null $receiver_id The receiver ID for targeted notifications
     * @param string|null $type The notification type
     * @param string|null $link Optional link to include
     */
    public function __construct($title, $description, $receiver_id = null, $type = null, $link = null)
    {
        $this->title = $title;
        $this->description = $description;
        $this->receiver_id = $receiver_id ?? '';
        $this->type = $type ?? '';
        $this->link = $link ?? '';
    }

    /**
     * Get the notification's delivery channels
     * 
     * @param mixed $notifiable The notifiable entity
     * @return array Array of delivery channels
     */
    public function via($notifiable)
    {
        return ['database', 'broadcast'];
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
            'title' => $this->title,
            'description' => $this->description,
            'receiver_id' => $this->receiver_id,
            'type' => $this->type,
            'link' => $this->link,
        ];
    }

    /**
     * Get the database representation of the notification
     * 
     * @param mixed $notifiable The notifiable entity
     * @return array Database representation of the notification
     */
    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'receiver_id' => $this->receiver_id,
            'type' => $this->type,
            'link' => $this->link,
        ];
    }

    /**
     * Get the broadcast representation of the notification
     * 
     * @param mixed $notifiable The notifiable entity
     * @return BroadcastMessage Broadcast representation of the notification
     */
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'link' => $this->link,
        ]);
    }
}
