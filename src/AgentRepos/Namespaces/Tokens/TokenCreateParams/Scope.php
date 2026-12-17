<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams;

/**
 * What the token lets a git client do; read or write. The default is write.
 */
enum Scope: string
{
    case READ = 'read';

    case WRITE = 'write';
}
