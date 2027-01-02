<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoListParams;

/**
 * The order of the sort field: asc or desc.
 */
enum Direction: string
{
    case ASC = 'asc';

    case DESC = 'desc';
}
