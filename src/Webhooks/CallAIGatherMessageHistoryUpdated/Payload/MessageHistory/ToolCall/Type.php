<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\CallAIGatherMessageHistoryUpdated\Payload\MessageHistory\ToolCall;

/**
 * The type of tool call.
 */
enum Type: string
{
    case FUNCTION = 'function';
}
