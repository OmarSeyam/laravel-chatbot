<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;

/**
 * Example agent showing how to accept conversation history.
 *
 * Rename this, register it under an alias in config/agents.php, and adjust
 * instructions()/tools()/schema() for what you actually need. The part that
 * matters for this package is the constructor and messages() method below:
 * AgentManager::resolve() passes the mapped history in as $messages when
 * one is available, so the agent can see prior turns of the conversation
 * instead of only the latest prompt.
 */
class ExampleAgent implements Agent, Conversational, HasTools, HasStructuredOutput
{
    use Promptable;

    public function __construct(public ?array $messages = null) {}

    /**
     * The instructions the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'Your role is ...';
    }

    /**
     * The list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return $this->messages ?? [];
    }

    // HasTools and HasStructuredOutput also require tools() and schema()
    // methods — add them (or drop those interfaces) depending on what this
    // agent actually needs to do.
}
