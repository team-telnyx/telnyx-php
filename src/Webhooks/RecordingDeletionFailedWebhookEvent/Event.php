<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\RecordingDeletionFailedWebhookEvent;

/**
 * Event type.
 */
enum Event: string
{
    case RECORDING_DELETION_FAILED = 'recording.deletion_failed';
}
