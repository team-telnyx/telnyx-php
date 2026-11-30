<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Sandbox;

/**
 * Why some of the sandbox's output is permanently missing from the archive:
 * `log_bucket_unavailable` (the log bucket couldn't be written), `node_lost` (the
 * sandbox's node was lost), `logs_missing` (output was lost on its way to the
 * archive), `logs_unverified` (the sandbox's output couldn't be counted, so the
 * archive can't be shown complete), or `size_cap_reached` (the output passed the
 * size cap).
 */
enum LogsIncompleteReason: string
{
    case LOG_BUCKET_UNAVAILABLE = 'log_bucket_unavailable';

    case NODE_LOST = 'node_lost';

    case LOGS_MISSING = 'logs_missing';

    case LOGS_UNVERIFIED = 'logs_unverified';

    case SIZE_CAP_REACHED = 'size_cap_reached';
}
