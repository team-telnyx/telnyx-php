<?php

declare(strict_types=1);

namespace Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVetting10dlc;

/**
 * Status of the vetting record.
 */
enum VettingStatus: string
{
    case PENDING = 'PENDING';

    case UNSCORE = 'UNSCORE';

    case ACTIVE = 'ACTIVE';

    case FAILED = 'FAILED';

    case EXPIRED = 'EXPIRED';
}
