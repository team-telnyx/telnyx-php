<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamDecision;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_DECISION = 'iam_decision';
}
