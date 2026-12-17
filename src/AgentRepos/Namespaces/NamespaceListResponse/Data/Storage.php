<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\NamespaceListResponse\Data;

/**
 * Where the namespace's repositories are stored. Always `customer`: repositories live in a bucket in the organization's own Telnyx Cloud Storage account.
 */
enum Storage: string
{
    case CUSTOMER = 'customer';
}
