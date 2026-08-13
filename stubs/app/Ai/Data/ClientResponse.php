<?php

namespace App\Ai\Data;

use Illuminate\Support\Collection;
use Laravel\Ai\Messages\MessageRole;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\Data\Usage;

final readonly class ClientResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public MessageRole $role,
        public array|string $content,
        public ?Collection $toolCalls,
        public ?Collection $toolResults,
        public ?Usage $usage,
        public ?Meta $meta,
    ) {}
}
