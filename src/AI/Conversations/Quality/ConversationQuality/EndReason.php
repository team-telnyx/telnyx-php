<?php

declare(strict_types=1);

namespace Telnyx\AI\Conversations\Quality\ConversationQuality;

/**
 * Why the call ended. `timeout` covers both the user idle timeout and the maximum call duration.
 */
enum EndReason: string
{
    case USER_HANGUP = 'user_hangup';

    case ASSISTANT_HANGUP = 'assistant_hangup';

    case TRANSFER = 'transfer';

    case ERROR = 'error';

    case TIMEOUT = 'timeout';

    case OTHER = 'other';
}
