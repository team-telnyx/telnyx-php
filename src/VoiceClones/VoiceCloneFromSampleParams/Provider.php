<?php

declare(strict_types=1);

namespace Telnyx\VoiceClones\VoiceCloneFromSampleParams;

/**
 * Voice clone provider. Defaults to `telnyx`.
 */
enum Provider: string
{
    case TELNYX = 'telnyx';

    case MINIMAX = 'minimax';

    case RESEMBLE = 'resemble';
}
