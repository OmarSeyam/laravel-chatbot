<?php

namespace App\Ai\Contracts;

use App\Ai\Data\ChatPayload;
use App\Ai\Data\ClientResponse;

interface LLMClient
{
    public function generate(ChatPayload $payload): ClientResponse;
}
