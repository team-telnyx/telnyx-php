<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Sandbox;

/**
 * Why the sandbox ended. Always set once `state` is `terminated`.
 *
 * - Before running: `queue_timeout`, `terminated_by_user` (cancelled while queued), `image_pull_failed` (the image can't be used; `termination_message` says why when it's known), `no_command` (the image has no ENTRYPOINT or CMD and no `command` was given), `secret_not_found` (a secret named in `secrets` couldn't be read when the sandbox started; `termination_message` says which), `account_suspended`, `killed_by_operator`, `spend_limit_reached`, `internal_error`.
 * - From running: `exit` (see `exit_code`), `timeout`, `idle_timeout`, `terminated_by_user`, `oom_killed`, `disk_limit_exceeded`, `account_suspended`, `killed_by_operator`, `spend_limit_reached`, `node_lost`, `internal_error`.
 *
 * `spend_limit_reached`: your account, or the API key that created the sandbox, reached its Sandboxes spend limit. A sandbox ended this way isn't restarted when the limit is raised.
 */
enum TerminationReason: string
{
    case EXIT = 'exit';

    case TIMEOUT = 'timeout';

    case IDLE_TIMEOUT = 'idle_timeout';

    case QUEUE_TIMEOUT = 'queue_timeout';

    case TERMINATED_BY_USER = 'terminated_by_user';

    case IMAGE_PULL_FAILED = 'image_pull_failed';

    case NO_COMMAND = 'no_command';

    case SECRET_NOT_FOUND = 'secret_not_found';

    case OOM_KILLED = 'oom_killed';

    case DISK_LIMIT_EXCEEDED = 'disk_limit_exceeded';

    case ACCOUNT_SUSPENDED = 'account_suspended';

    case KILLED_BY_OPERATOR = 'killed_by_operator';

    case SPEND_LIMIT_REACHED = 'spend_limit_reached';

    case NODE_LOST = 'node_lost';

    case INTERNAL_ERROR = 'internal_error';
}
