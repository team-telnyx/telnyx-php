<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\IamServiceAccount;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case SERVICE_ACCOUNT = 'service_account';
}
