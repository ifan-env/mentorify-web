<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message)
    {
        $this->message->load('sender:id,name');
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.' . $this->message->conversation_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id'             => $this->message->id,
            'conversation_id'=> $this->message->conversation_id,
            'sender_id'      => $this->message->sender_id,
            'receiver_id'    => $this->message->receiver_id,
            'message'        => $this->message->message,
            'message_type'   => $this->message->message_type,
            'attachment_url' => $this->message->attachment_url,
            'is_read'        => $this->message->is_read,
            'created_at'     => $this->message->created_at->toIso8601String(),
            'sender'         => [
                'id'   => $this->message->sender->id,
                'name' => $this->message->sender->name,
            ],
        ];
    }
}
