<?php

namespace App\Ai\Services;

use App\Ai\Data\ClientResponse;
use App\Ai\Mappers\LaravelAIMessageMapper;
use App\Models\AgentConversation;
use App\Models\AgentConversationMessage;
use Illuminate\Support\Facades\Auth;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Messages\MessageRole;

final class MessageService
{
    public function __construct(
        private readonly LaravelAIMessageMapper $mapper,
    ) {}

    public function storeUserMessage(
        AgentConversation $conversation,
        string $content,
        string $agent,
    ): AgentConversationMessage {
        return $conversation->messages()->create([
            'role' => MessageRole::User,
            'content' => $content,
            'agent' => $agent,
            'user_id' => Auth::id(),
        ]);
    }

    public function storeAssistantMessage(
        AgentConversation $conversation,
        ClientResponse $response,
        string $agent,
    ): AgentConversationMessage {
        // $response->content is either a plain string (a normal text reply)
        // or an array (structured output from a HasStructuredOutput agent).
        // Only the array case needs encoding — json_encode()-ing a string
        // wraps it in an extra pair of quotes, which would corrupt a plain
        // reply. `structured` records which case this row is, so it can be
        // decoded correctly wherever it's read back (see AIChat's Blade view).
        $structured = is_array($response->content);

        return $conversation->messages()->create([
            'role' => $response->role,
            'content' => $structured ? json_encode($response->content) : $response->content,
            'structured' => $structured,
            'agent' => $agent,
            // Use the model's actual snake_case column names here
            // (tool_calls / tool_results) — anything else is silently
            // dropped by mass assignment since it won't match $fillable.
            'tool_calls' => $response->toolCalls,
            'tool_results' => $response->toolResults,
            'usage' => $response->usage,
            'meta' => $response->meta,
        ]);
    }

    /**
     * @return Message[]
     */
    public function history(
        AgentConversation $conversation,
    ): array {
        return $this->mapper->map($conversation->messages()->oldest()->get());
    }
}
