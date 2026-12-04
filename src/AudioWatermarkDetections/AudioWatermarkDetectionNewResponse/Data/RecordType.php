<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case AUDIO_WATERMARK_DETECTION = 'audio_watermark_detection';
}
