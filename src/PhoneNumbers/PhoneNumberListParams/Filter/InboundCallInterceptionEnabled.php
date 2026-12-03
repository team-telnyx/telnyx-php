<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams\Filter;

/**
 * If "true", return only numbers with inbound call interception configured. If "false", only numbers without.
 */
enum InboundCallInterceptionEnabled: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
