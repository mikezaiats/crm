<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class CustomDbChannel
{
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toDatabase($notifiable);

        return $notifiable->routeNotificationFor('database')->create([
            'id' => $data['notification_id'],
            'type' => get_class($notification),
            'data' => $data,
            'notifiable_id' => $notifiable->id,
            'read_at' => null,
        ]);
    }
}
