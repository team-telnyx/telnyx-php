<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams\Filter;

/**
 * If "true", return only numbers with mobile voice enabled.
 */
enum MobileVoiceEnabled: string
{
    case TRUE = 'true';

    case FALSE = 'false';
}
