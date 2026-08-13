<?php

namespace App\Ai\Services;

use InvalidArgumentException;
use Laravel\Ai\Contracts\Agent;

final class AgentManager
{
    public function resolve(string $alias, ?array $messages = null): Agent
    {
        $agent = config("agents.$alias");

        if (! is_string($agent)) {
            throw new InvalidArgumentException("No agent is registered for alias [{$alias}]. Add it to config/agents.php.");
        }

        if ($messages) {
            return app()->make($agent, ['messages' => $messages]);
        }

        return app()->make($agent);
    }
}
