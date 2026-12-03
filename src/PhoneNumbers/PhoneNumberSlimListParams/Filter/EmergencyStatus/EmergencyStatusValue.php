<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter\EmergencyStatus;

enum EmergencyStatusValue: string
{
    case DISABLED = 'disabled';

    case PROVISIONING = 'provisioning';

    case ACTIVE = 'active';

    case DEPROVISIONING = 'deprovisioning';

    case PROVISIONING_FAILED = 'provisioning-failed';
}
