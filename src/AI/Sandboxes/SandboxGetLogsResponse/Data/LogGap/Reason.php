<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data\LogGap;

/**
 * Why the output isn't there: `expired` (past its retention, removed from your bucket, or changed there), `log_bucket_unavailable` (your log bucket couldn't be written, so the output wasn't stored), or `size_cap_reached` (the sandbox's output passed the size cap).
 */
enum Reason: string
{
    case EXPIRED = 'expired';

    case LOG_BUCKET_UNAVAILABLE = 'log_bucket_unavailable';

    case SIZE_CAP_REACHED = 'size_cap_reached';
}
