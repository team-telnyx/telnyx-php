<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSession\Config;

use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;
use Telnyx\MeetingSessions\MeetingSession\Config\RecordingRetention\DeleteAt;
use Telnyx\MeetingSessions\MeetingSession\Config\RecordingRetention\Hours;

/**
 * Automatic recording deletion policy set at creation. A days value is returned as hours.
 *
 * @phpstan-import-type HoursShape from \Telnyx\MeetingSessions\MeetingSession\Config\RecordingRetention\Hours
 * @phpstan-import-type DeleteAtShape from \Telnyx\MeetingSessions\MeetingSession\Config\RecordingRetention\DeleteAt
 *
 * @phpstan-type RecordingRetentionVariants = Hours|DeleteAt
 * @phpstan-type RecordingRetentionShape = RecordingRetentionVariants|HoursShape|DeleteAtShape
 */
final class RecordingRetention implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [Hours::class, DeleteAt::class];
    }
}
