<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case SERVICE_ACCOUNT_FEDERATED_CREDENTIAL = 'service_account_federated_credential';
}
