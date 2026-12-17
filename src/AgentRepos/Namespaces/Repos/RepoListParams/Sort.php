<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoListParams;

/**
 * The field the page is ordered by. The order within one sort value is by name.
 */
enum Sort: string
{
    case CREATED_AT = 'created_at';

    case UPDATED_AT = 'updated_at';

    case LAST_PUSH_AT = 'last_push_at';

    case NAME = 'name';
}
