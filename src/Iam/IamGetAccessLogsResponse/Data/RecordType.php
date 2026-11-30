<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamGetAccessLogsResponse\Data;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_ACCESS_LOG = 'iam_access_log';
}
