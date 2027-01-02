<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse\Data;

/**
 * Identifies the resource type.
 */
enum RecordType: string
{
    case VOICE_SAMPLE_REFERENCE = 'voice_sample_reference';
}
