<?php

namespace App\Ai\Services;

use App\Ai\Contracts\LLMClient;
use App\Ai\Data\ChatPayload;
use App\Ai\Data\ChatRequest;

class ChatService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private readonly AgentManager $agentManager,
        private readonly ConversationService $conversationService,
        private readonly MessageService $messageService,
        private readonly LLMClient $client,
    ) {}

    public function ask(ChatRequest $request): array
    {
        $prompt = trim($request->prompt);

        // Get or create the conversation
        $conversation = $this->conversationService->resolve($request);

        // Load conversation history before appending the new user message
        $history = $this->messageService->history($conversation);

        // Save the user message
        $this->messageService->storeUserMessage(
            conversation: $conversation,
            content: $prompt,
            agent: $request->agent,
        );

        $agent = $this->agentManager->resolve($request->agent, $history);

        $payload = new ChatPayload(
            agent: $agent,
            prompt: $prompt,
        );

        $response = $this->client->generate($payload);

        // Save the assistant response
        $this->messageService->storeAssistantMessage(
            conversation: $conversation,
            response: $response,
            agent: $request->agent,
        );

        return [
            'conversation_id' => $conversation->id,
            'content' => $response->content,
        ];
    }
}
