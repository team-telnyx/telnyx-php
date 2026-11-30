<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionGetRecordingsResponse\Retention;

/**
 * scheduled: deletion is pending. deleted: the recording was deleted, or was already gone. skipped: the session produced no recording. failed: deletion was abandoned after retries; see failure_reason.
 */
enum Status: string
{
    case SCHEDULED = 'scheduled';

    case DELETED = 'deleted';

    case SKIPPED = 'skipped';

    case FAILED = 'failed';
}
