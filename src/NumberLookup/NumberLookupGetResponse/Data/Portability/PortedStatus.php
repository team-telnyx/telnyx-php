<?php

declare(strict_types=1);

namespace Telnyx\NumberLookup\NumberLookupGetResponse\Data\Portability;

/**
 * Indicates whether or not the requested phone number has been ported. Empty string unless the account is a Permitted NPAC User.
 */
enum PortedStatus: string
{
    case Y = 'Y';

    case N = 'N';

    case EMPTY = '';
}
