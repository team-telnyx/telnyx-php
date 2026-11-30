<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\RecordingDeletedWebhookEvent;

/**
 * Event type.
 */
enum Event: string
{
    case RECORDING_DELETED = 'recording.deleted';
}
