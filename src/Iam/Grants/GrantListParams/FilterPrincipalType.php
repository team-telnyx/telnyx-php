<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants\GrantListParams;

/**
 * Keep grants for this principal type: `user`, `service_account`, or `group`.
 */
enum FilterPrincipalType: string
{
    case USER = 'user';

    case SERVICE_ACCOUNT = 'service_account';

    case GROUP = 'group';
}
