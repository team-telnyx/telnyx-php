<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\CallAIGatherMessageHistoryUpdated\Payload\MessageHistory;

/**
 * The role of the message sender. `tool` entries are the results of tools the assistant called.
 */
enum Role: string
{
    case ASSISTANT = 'assistant';

    case USER = 'user';

    case TOOL = 'tool';
}
