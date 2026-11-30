<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements\StatementUpdateParams;

/**
 * Whether the statement allows or denies its actions.
 */
enum Effect: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
