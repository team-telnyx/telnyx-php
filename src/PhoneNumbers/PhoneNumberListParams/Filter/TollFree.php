<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams\Filter;

/**
 * If present, filter to numbers that are ("true") or are not ("false") toll-free.
 */
enum TollFree: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
