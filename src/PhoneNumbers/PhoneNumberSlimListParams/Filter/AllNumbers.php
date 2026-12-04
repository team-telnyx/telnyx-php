<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter;

/**
 * This parameter has no effect. It does not include deleted or ported-out numbers.
 */
enum AllNumbers: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
