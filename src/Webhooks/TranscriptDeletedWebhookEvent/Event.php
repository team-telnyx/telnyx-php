<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\TranscriptDeletedWebhookEvent;

/**
 * Event type.
 */
enum Event: string
{
    case TRANSCRIPT_DELETED = 'transcript.deleted';
}
