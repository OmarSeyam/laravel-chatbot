<?php

namespace App\Ai\Data;

final readonly class ChatRequest
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $prompt,
        public ?string $conversationId,
        public string $agent,
    ) {}
}
