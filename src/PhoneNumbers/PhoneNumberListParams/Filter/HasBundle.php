<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams\Filter;

/**
 * If "true", return only numbers assigned to a bundle. If "false", only numbers without a bundle.
 */
enum HasBundle: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
