<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamExplainParams;

/**
 * Whether the principal is a user or a service account.
 */
enum PrincipalType: string
{
    case USER = 'user';

    case SERVICE_ACCOUNT = 'service_account';
}
