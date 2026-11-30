<?php

declare(strict_types=1);

namespace Telnyx\DNSServers\DNSServer;

/**
 * The resource type.
 */
enum RecordType: string
{
    case DNS_SERVER = 'dns_server';
}
