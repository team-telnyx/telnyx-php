<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams\Filter;

/**
 * When true, returns numbers with no tags. When false, no tag filtering is applied.
 */
enum WithoutTags: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
