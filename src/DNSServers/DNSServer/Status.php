<?php

declare(strict_types=1);

namespace Telnyx\DNSServers\DNSServer;

/**
 * `provisioning`: deployment is queued or running. `provisioned`: the server serves the current configuration. `failed`: deployment failed. `deleting`: removal is queued or running. If deployment fails, send `PATCH /dns_servers/{id}` with `{}` to retry.
 */
enum Status: string
{
    case PROVISIONING = 'provisioning';

    case PROVISIONED = 'provisioned';

    case FAILED = 'failed';

    case DELETING = 'deleting';
}
