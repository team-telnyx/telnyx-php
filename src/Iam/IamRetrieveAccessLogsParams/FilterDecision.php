<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamRetrieveAccessLogsParams;

/**
 * Keeps the allowed or the refused requests.
 */
enum FilterDecision: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
