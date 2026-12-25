<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples\VoiceSampleData;

/**
 * How the sample was created: `upload` for an uploaded recording, or `clone` when rebuilt from a voice clone's stored copy (often only 10 seconds).
 */
enum Source: string
{
    case UPLOAD = 'upload';

    case CLONE = 'clone';
}
