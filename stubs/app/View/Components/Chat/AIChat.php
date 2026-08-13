<?php

namespace App\View\Components\Chat;

use App\Models\AgentConversationMessage;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

class AIChat extends Component
{
    public Collection $conversation;

    /**
     * Create a new class instance.
     */
    public function __construct(public ?string $conversationId = null)
    {
        $this->conversation = AgentConversationMessage::query()
            ->where('conversation_id', $conversationId)
            ->oldest()
            ->select('role', 'content', 'structured')
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.chat.a-i-chat');
    }
}
