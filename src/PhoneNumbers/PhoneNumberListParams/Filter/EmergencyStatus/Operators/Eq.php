<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\EmergencyStatus\Operators;

enum Eq: string
{
    case DISABLED = 'disabled';

    case PROVISIONING = 'provisioning';

    case ACTIVE = 'active';

    case DEPROVISIONING = 'deprovisioning';

    case PROVISIONING_FAILED = 'provisioning-failed';
}
