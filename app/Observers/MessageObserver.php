<?php

namespace App\Observers;

use App\Models\Message;
use App\Services\NotificationService;

class MessageObserver
{
    public function created(Message $message): void
    {
        $conversation = $message->conversation;
        if (! $conversation) {
            return;
        }

        $senderId   = $message->sender_id;
        $sender     = $message->sender;
        $senderName = $sender?->username ?? 'Ai đó';

        // Xác định người nhận (không phải người gửi)
        $recipientId = $senderId === $conversation->buyer_id
            ? $conversation->seller_id
            : $conversation->buyer_id;

        // Không tự notify chính mình
        if ($recipientId === $senderId) {
            return;
        }

        $preview = mb_substr($message->content ?? '[Hình ảnh]', 0, 100);

        NotificationService::send(
            userId: $recipientId,
            type: 'message',
            title: "Tin nhắn mới từ {$senderName}",
            content: $preview,
            data: [
                'url'             => "/messages/{$conversation->id}",
                'conversation_id' => $conversation->id,
                'message_id'      => $message->id,
                'sender_id'       => $senderId,
            ]
        );
    }
}