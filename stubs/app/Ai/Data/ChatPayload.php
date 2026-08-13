<?php

namespace App\Ai\Data;

use Laravel\Ai\Contracts\Agent;

final readonly class ChatPayload
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Agent $agent,
        public string $prompt,
    ) {}
}
