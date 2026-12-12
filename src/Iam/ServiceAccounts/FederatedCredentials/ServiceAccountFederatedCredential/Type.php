<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;

/**
 * The platform that signs the workloads' tokens.
 */
enum Type: string
{
    case GITHUB = 'github';
}
