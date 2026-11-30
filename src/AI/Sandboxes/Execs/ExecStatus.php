<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs;

/**
 * `starting` → `running` → `exited`. `failed`: the process was never confirmed started (see `reason`: `sandbox_terminated`, `agent_unavailable`, `cancelled` or `agent_error`). An `agent_unavailable` or `cancelled` exec can still move on to `running`, `exited` or `terminated` if its start did reach the sandbox. `terminated`: the process was stopped because the sandbox ended or the exec's `timeout` was reached.
 */
enum ExecStatus: string
{
    case STARTING = 'starting';

    case RUNNING = 'running';

    case EXITED = 'exited';

    case FAILED = 'failed';

    case TERMINATED = 'terminated';
}
