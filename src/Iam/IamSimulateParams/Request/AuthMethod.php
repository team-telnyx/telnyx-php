<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamSimulateParams\Request;

/**
 * Authentication method of the hypothetical request. Actual API-key scopes are not evaluated.
 */
enum AuthMethod: string
{
    case V2_API_KEY = 'v2_api_key';

    case OAUTH2 = 'oauth2';

    case SERVICE_ACCOUNT_TOKEN = 'service_account_token';

    case WORKLOAD_IDENTITY_TOKEN = 'workload_identity_token';
}
