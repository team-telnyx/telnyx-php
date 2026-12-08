<?php

declare(strict_types=1);

namespace Telnyx\PortingPhoneNumbers\PortingPhoneNumber;

/**
 * The current status of the porting order.
 */
enum PortingOrderStatus: string
{
    case DRAFT = 'draft';

    case IN_PROCESS = 'in-process';

    case SUBMITTED = 'submitted';

    case EXCEPTION = 'exception';

    case FOC_DATE_CONFIRMED = 'foc-date-confirmed';

    case ACTIVATION_IN_PROGRESS = 'activation-in-progress';

    case CANCEL_PENDING = 'cancel-pending';

    case PORTED = 'ported';

    case CANCELLED = 'cancelled';
}
