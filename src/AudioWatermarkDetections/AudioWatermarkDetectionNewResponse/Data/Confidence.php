<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data;

/**
 * How much to rely on `watermark_detected`. When a watermark was detected, the confidence of the best channel; otherwise the confidence of the least certain channel.
 *
 * - `high`: the watermark read directly; or no watermark and no sign of one in at least 20 seconds of audio, or in a channel of digital silence.
 * - `medium`: the watermark read only after a wider search, for example after skipping unmarked stretches; or no watermark and no sign of one in less than 20 seconds of audio.
 * - `low`: no watermark could be read, but the audio shows signs of one (for example, marked audio too damaged by compression to read); or less than 2 seconds of audio.
 */
enum Confidence: string
{
    case HIGH = 'high';

    case MEDIUM = 'medium';

    case LOW = 'low';
}
