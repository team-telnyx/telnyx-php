<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements\StatementCreateParams;

/**
 * Whether the statement allows or denies its actions.
 */
enum Effect: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
