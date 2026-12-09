<?php

declare(strict_types=1);

namespace Telnyx\SimCards\SimCardListParams\Filter;

/**
 * When true, returns only SIM cards on the enterprise organization EID whitelist. When false or omitted, applies no enterprise filtering.
 */
enum Enterprise: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
