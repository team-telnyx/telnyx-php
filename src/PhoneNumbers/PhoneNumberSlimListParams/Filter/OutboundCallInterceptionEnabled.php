<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter;

/**
 * If "true", return only numbers with outbound call interception configured. If "false", only numbers without.
 */
enum OutboundCallInterceptionEnabled: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
