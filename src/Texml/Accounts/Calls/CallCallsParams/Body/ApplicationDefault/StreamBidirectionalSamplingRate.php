<?php

declare(strict_types=1);

namespace Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\ApplicationDefault;

/**
 * Audio sampling rate for bidirectional streaming, in Hz. Requires `StreamUrl`.
 */
enum StreamBidirectionalSamplingRate: int
{
    case RATE_8000 = 8000;

    case RATE_16000 = 16000;

    case RATE_22050 = 22050;

    case RATE_24000 = 24000;

    case RATE_48000 = 48000;
}
