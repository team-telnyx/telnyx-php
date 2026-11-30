<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams;

use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\Days;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\DeleteAt;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\Hours;

/**
 * Deletes the recording automatically. Supply exactly one of hours, days, or delete_at. Requires recording to be enabled: on Google Meet and Teams that means recording_export.bucket, and recording: false with a retention policy is rejected with 400. On Zoom the recording held by the Meeting service is deleted; that recording is removed after 167 hours at the latest, so a longer policy does not keep it longer. Fixed at creation. Only the recording is deleted; the session, transcript, events, and artifacts are kept. Returns 503 not_configured when automatic deletion is unavailable.
 *
 * @phpstan-import-type HoursShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\Hours
 * @phpstan-import-type DaysShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\Days
 * @phpstan-import-type DeleteAtShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\DeleteAt
 *
 * @phpstan-type RecordingRetentionVariants = Hours|Days|DeleteAt
 * @phpstan-type RecordingRetentionShape = RecordingRetentionVariants|HoursShape|DaysShape|DeleteAtShape
 */
final class RecordingRetention implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [Hours::class, Days::class, DeleteAt::class];
    }
}
