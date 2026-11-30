<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Sandbox;

/**
 * Fixed at create.
 */
enum NetworkMode: string
{
    case PUBLIC = 'public';

    case BLOCKED = 'blocked';

    case ALLOWLIST = 'allowlist';
}
