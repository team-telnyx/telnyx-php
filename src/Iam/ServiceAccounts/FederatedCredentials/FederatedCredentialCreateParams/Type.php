<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams;

/**
 * The platform that signs the workloads' tokens.
 */
enum Type: string
{
    case GITHUB = 'github';
}
