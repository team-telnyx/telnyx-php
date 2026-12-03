<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter;

/**
 * If "true", return only numbers with no connection set or a connection that only forwards. Cannot be used with connection filters.
 */
enum NoConnectionOrForwardOnly: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
