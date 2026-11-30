<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements\RoleStatement;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_ROLE_STATEMENT = 'iam_role_statement';
}
