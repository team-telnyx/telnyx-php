<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants\IamGrant;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_GRANT = 'iam_grant';
}
