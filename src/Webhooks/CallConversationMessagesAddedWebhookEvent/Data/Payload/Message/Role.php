<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\CallConversationMessagesAddedWebhookEvent\Data\Payload\Message;

/**
 * The author of the message.
 */
enum Role: string
{
    case USER = 'user';

    case ASSISTANT = 'assistant';

    case TOOL = 'tool';
}
