<?php

declare(strict_types=1);

namespace Telnyx\Messaging10dlc\Brand\ExternalVetting\ExternalVettingListParams;

enum VettingStatus: string
{
    case PENDING = 'PENDING';

    case UNSCORE = 'UNSCORE';

    case ACTIVE = 'ACTIVE';

    case FAILED = 'FAILED';

    case EXPIRED = 'EXPIRED';
}
