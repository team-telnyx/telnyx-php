<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\IamServiceAccount;

/**
 * `inactive` once the service account is disabled. Its tokens authenticate only while it is `active`.
 */
enum Status: string
{
    case ACTIVE = 'active';

    case INACTIVE = 'inactive';
}
