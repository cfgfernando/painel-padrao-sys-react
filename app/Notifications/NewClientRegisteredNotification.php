<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewClientRegisteredNotification extends Notification
{
    use Queueable;

    public $client;

    /**
     * Create a new notification instance.
     */
    public function __construct(\App\Models\Client $client)
    {
        $this->client = $client;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'client_id' => $this->client->id,
            'client_name' => $this->client->name,
            'client_phone' => $this->client->phone,
            'message' => 'Novo cliente registrado: ' . $this->client->name,
            'url' => route('clients.edit', $this->client->id)
        ];
    }
}
