<?php

namespace App\Ai\Services;

use App\Ai\Data\ChatRequest;
use App\Models\AgentConversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

final class ConversationService
{
    public function resolve(ChatRequest $request): AgentConversation
    {
        return $request->conversationId
            ? $this->find($request->conversationId)
            : $this->create(
                title: Str::words($request->prompt, 8),
            );
    }

    public function find(string $id): AgentConversation
    {
        // Scoped to the authenticated user so one user can't resume/read
        // another user's conversation by guessing its id.
        return AgentConversation::query()
            ->where('user_id', Auth::id())
            ->findOrFail($id);
    }

    public function create(string $title): AgentConversation
    {
        return AgentConversation::query()->create([
            'title' => $title,
            'user_id' => Auth::id(),
        ]);
    }
}
