<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamDecision;

/**
 * `allow` or `deny`, or `not_iam_managed` when IAM does not decide the request: the organization has not enabled IAM, or the principal is the organization owner.
 */
enum Decision: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';

    case NOT_IAM_MANAGED = 'not_iam_managed';
}
