<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants\GrantListParams;

/**
 * Keeps the grants to users or to service accounts.
 */
enum FilterPrincipalType: string
{
    case USER = 'user';

    case SERVICE_ACCOUNT = 'service_account';
}
