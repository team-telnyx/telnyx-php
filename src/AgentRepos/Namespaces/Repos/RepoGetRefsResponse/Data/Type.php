<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetRefsResponse\Data;

/**
 * branch for refs/heads/*, tag for refs/tags/*, head for the leading HEAD item, other otherwise.
 */
enum Type: string
{
    case BRANCH = 'branch';

    case TAG = 'tag';

    case OTHER = 'other';

    case HEAD = 'head';
}
