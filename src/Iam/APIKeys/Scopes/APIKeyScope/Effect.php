<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes\APIKeyScope;

/**
 * Whether the statement allows or denies its actions to the key.
 */
enum Effect: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
