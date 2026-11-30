<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\IamRole;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_ROLE = 'iam_role';
}
