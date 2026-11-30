<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamGetAccessLogsResponse\Data;

/**
 * Whether the request was allowed or refused.
 */
enum Decision: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
