<?php

namespace App\Ai\Mappers;

use App\Models\AgentConversationMessage;
use Laravel\Ai\Messages\Message;

final class LaravelAIMessageMapper
{
    /**
     * @param  iterable<AgentConversationMessage>  $messages
     * @return Message[]
     */
    public function map(iterable $messages): array
    {
        $mappedMessages = [];

        foreach ($messages as $message) {
            // $message->role is already a MessageRole enum instance because
            // AgentConversationMessage casts the `role` column to MessageRole::class.
            //
            // $message->content is passed through as stored — MessageService
            // already encodes it correctly at write time (JSON for
            // structured output, plain text otherwise), so encoding it again
            // here would double-encode plain text replies.
            $mappedMessages[] = new Message(
                role: $message->role,
                content: $message->content,
            );
        }

        return $mappedMessages;
    }
}
