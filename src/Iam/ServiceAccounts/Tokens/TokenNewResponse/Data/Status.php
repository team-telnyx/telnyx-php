<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse\Data;

/**
 * `inactive` once the token is deactivated, and `expired` once its `expires_at` has passed.
 */
enum Status: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';

    case EXPIRED = 'expired';
}
