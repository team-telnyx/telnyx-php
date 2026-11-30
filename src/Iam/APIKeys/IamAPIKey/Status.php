<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\IamAPIKey;

/**
 * The key's status.
 */
enum Status: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';

    case EXPIRED = 'expired';

    case DELETED = 'deleted';
}
