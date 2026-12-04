<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberUpdateParams;

/**
 * Direction in which noise suppression is applied, or disabled.
 */
enum NoiseSuppression: string
{
    case INBOUND = 'inbound';

    case OUTBOUND = 'outbound';

    case BOTH = 'both';

    case DISABLED = 'disabled';
}
