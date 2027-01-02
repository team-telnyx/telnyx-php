<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetGet3Response\Data;

/**
 * blob, tree, or commit for a submodule entry.
 */
enum Type: string
{
    case BLOB = 'blob';

    case TREE = 'tree';

    case COMMIT = 'commit';
}
