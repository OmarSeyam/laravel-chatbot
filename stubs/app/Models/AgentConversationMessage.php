<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Ai\Messages\MessageRole;

#[Fillable(['role', 'content', 'structured', 'agent', 'user_id', 'usage', 'meta', 'attachments', 'tool_calls', 'tool_results'])]
class AgentConversationMessage extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AgentConversation::class, 'conversation_id');
    }

    /**
     * `role` is cast to the MessageRole backed enum so it comes back as an
     * enum instance rather than a raw string — pass a MessageRole case in
     * when creating a message and read $message->role as one when you use
     * it later.
     *
     * `content` can hold either plain text or a JSON-encoded structured
     * payload (from an agent using HasStructuredOutput) — `structured`
     * records which one a given row is, so anything reading `content` back
     * (the Blade chat view, an agent's message history, etc.) knows whether
     * to json_decode() it first.
     */
    protected $casts = [
        'role' => MessageRole::class,
        'structured' => 'boolean',
        'usage' => 'json',
        'meta' => 'json',
        'attachments' => 'json',
        'tool_calls' => 'json',
        'tool_results' => 'json',
    ];
}
