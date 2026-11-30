<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Execs\Exec;

/**
 * Why an exec is `failed` or `terminated`:
 * - `sandbox_terminated`: the sandbox ended (or was ending) first;
 * - `timeout`: the exec's `timeout` was reached;
 * - `agent_unavailable`: the sandbox didn't confirm the start in time;
 * - `cancelled`: killed with `SIGKILL` before its start was confirmed. If the start had in fact reached the sandbox, the exec moves on to what really ran, then exits from the kill;
 * - `agent_error`: the sandbox returned an inconsistent answer.
 */
enum Reason: string
{
    case SANDBOX_TERMINATED = 'sandbox_terminated';

    case TIMEOUT = 'timeout';

    case AGENT_UNAVAILABLE = 'agent_unavailable';

    case CANCELLED = 'cancelled';

    case AGENT_ERROR = 'agent_error';
}
