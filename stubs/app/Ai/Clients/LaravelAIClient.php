<?php

namespace App\Ai\Clients;

use App\Ai\Contracts\LLMClient;
use App\Ai\Data\ChatPayload;
use App\Ai\Data\ClientResponse;
use Laravel\Ai\Messages\MessageRole;

final readonly class LaravelAIClient implements LLMClient
{
    public function generate(ChatPayload $payload): ClientResponse
    {
        $response = $payload->agent->prompt(
            $payload->prompt,
        );

        return new ClientResponse(
            role: MessageRole::Assistant,
            content: $response->structured ?? $response->text,
            toolCalls: $response->toolCalls,
            toolResults: $response->toolResults,
            usage: $response->usage,
            meta: $response->meta
        );
    }
}
