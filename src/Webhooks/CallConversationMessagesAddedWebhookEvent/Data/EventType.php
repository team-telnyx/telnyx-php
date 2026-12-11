<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\CallConversationMessagesAddedWebhookEvent\Data;

/**
 * The type of event being delivered.
 */
enum EventType: string
{
    case CALL_CONVERSATION_MESSAGES_ADDED = 'call.conversation.messages_added';
}
