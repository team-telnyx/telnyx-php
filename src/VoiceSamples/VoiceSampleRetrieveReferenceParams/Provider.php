<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams;

/**
 * Provider of the target model. Defaults to `telnyx`.
 */
enum Provider: string
{
    case TELNYX = 'telnyx';

    case MINIMAX = 'minimax';

    case RESEMBLE = 'resemble';
}
