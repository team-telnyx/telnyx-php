<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveTokensParams;

/**
 * Which tokens to list: active (the default), expired, revoked or all, judged at the time of the request.
 */
enum State: string
{
    case ACTIVE = 'active';

    case EXPIRED = 'expired';

    case REVOKED = 'revoked';

    case ALL = 'all';
}
