<?php

declare(strict_types=1);

namespace Telnyx\Networks\NetworkListInterfacesParams\Filter;

/**
 * The interface status to filter on.
 */
enum Status: string
{
    case CREATED = 'created';

    case PROVISIONING = 'provisioning';

    case PROVISIONED = 'provisioned';

    case DELETING = 'deleting';

    case FAILED = 'failed';
}
