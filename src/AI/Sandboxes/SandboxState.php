<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

/**
 * Lifecycle state: `queued` → `preparing` (GPU preparation, when needed) →
 * `scheduled` → `starting` (pulling the image) → `running` → `terminated`.
 * Any non-terminal state can go straight to `terminated`, which is final.
 */
enum SandboxState: string
{
    case QUEUED = 'queued';

    case PREPARING = 'preparing';

    case SCHEDULED = 'scheduled';

    case STARTING = 'starting';

    case RUNNING = 'running';

    case TERMINATED = 'terminated';
}
