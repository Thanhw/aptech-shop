<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Gửi 1 notification cho user
     */
    public static function send(
        int $userId,
        string $type,
        string $title,
        ?string $content = null,
        array $data = []
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'content' => $content,
            'data'    => $data,
        ]);
    }

    /**
     * Gửi notification cho nhiều user
     */
    public static function sendMany(
        array $userIds,
        string $type,
        string $title,
        ?string $content = null,
        array $data = []
    ): void {
        foreach (array_unique($userIds) as $userId) {
            self::send($userId, $type, $title, $content, $data);
        }
    }
}