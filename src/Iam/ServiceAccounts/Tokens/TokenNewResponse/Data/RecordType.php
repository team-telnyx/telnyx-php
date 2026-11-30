<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse\Data;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case SERVICE_ACCOUNT_TOKEN = 'service_account_token';
}
