<?php

declare(strict_types=1);

namespace Telnyx\NetworkCoverage;

enum AvailableService: string
{
    case CLOUD_VPN = 'cloud_vpn';

    case DNS_SERVER = 'dns_server';

    case NG_PRIVATE_WIRELESS_GATEWAY = 'ng_private_wireless_gateway';

    case PRIVATE_WIRELESS_GATEWAY = 'private_wireless_gateway';

    case PUBLIC_INTERNET_GATEWAY = 'public_internet_gateway';

    case TAILSCALE_SUBNET_ROUTER = 'tailscale_subnet_router';

    case VIRTUAL_CROSS_CONNECT = 'virtual_cross_connect';

    case WIRELESS_PCEF = 'wireless_pcef';
}
