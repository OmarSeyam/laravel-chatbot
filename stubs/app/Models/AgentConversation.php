<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Override;

#[Fillable(['user_id', 'title'])]
class AgentConversation extends Model
{
    use HasUuids, Prunable;

    public $incrementing = false;

    protected $keyType = 'string';

    public function messages(): HasMany
    {
        return $this->hasMany(AgentConversationMessage::class, 'conversation_id');
    }

    /**
     * Example relation only — remove or replace it.
     *
     * This shows the pattern for linking a conversation to whatever it
     * eventually produces in your app (here, a Post). To link your own
     * model the same way: add a `conversation_id` foreign key column to
     * that model's table, then define a matching relation here (and the
     * inverse `belongsTo(AgentConversation::class)` on that model) so you
     * can pull the conversation — and its full message history — behind
     * anything it created.
     */
    public function post(): HasOne
    {
        return $this->hasOne(Post::class, 'conversation_id');
    }

    /**
     * Conversations older than an hour are pruned automatically, except
     * ones already linked to a Post (see the note on post() above — adjust
     * this to whichever relation replaces it, or drop whereDoesntHave()
     * entirely if you don't need to protect anything from pruning).
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<=', now()->subHour())->whereDoesntHave('post');
    }

    /**
     * Deleting a conversation — whether by hand or via pruning — deletes
     * its messages along with it, so nothing is left orphaned.
     */
    protected static function booted()
    {
        static::deleting(function (AgentConversation $conversation) {
            $conversation->messages()->delete();
        });
    }
}
