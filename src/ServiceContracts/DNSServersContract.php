<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\DNSServers\DNSForwardZone;
use Telnyx\DNSServers\DNSServer;
use Telnyx\DNSServers\DNSServerDeleteResponse;
use Telnyx\DNSServers\DNSServerGetResponse;
use Telnyx\DNSServers\DNSServerListParams\Filter;
use Telnyx\DNSServers\DNSServerNewResponse;
use Telnyx\DNSServers\DNSServerUpdateResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type FilterShape from \Telnyx\DNSServers\DNSServerListParams\Filter
 * @phpstan-import-type DNSForwardZoneShape from \Telnyx\DNSServers\DNSForwardZone
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface DNSServersContract
{
    /**
     * @api
     *
     * @param string $name A name for the DNS server. The name cannot contain only whitespace.
     * @param string $networkID the ID of the Network that owns the DNS server
     * @param string $regionCode The region in which to create the DNS server. The region must support DNS servers and be available to the account.
     * @param list<DNSForwardZone|DNSForwardZoneShape> $forwardZones Zones whose queries go to resolvers on the Network. These zones cannot overlap each other, served zones, or `private.telnyxcompute.com`. Zones and forward zones together can contain at most 19 names. Forward-zone resolvers must accept DNS over TCP port 53.
     * @param list<string> $forwarders Up to three IPv4 resolvers reachable through the Network for names outside the served and forwarded zones. An omitted or empty list uses public upstream resolvers instead. Loopback, unspecified, multicast, link-local, and DNS server addresses in `172.27.240.0/21` are not allowed.
     * @param list<string> $zones Additional zones besides `private.telnyxcompute.com`, which every server serves. Names are lowercased without a trailing dot. Zones cannot repeat, nest, or overlap the built-in zone or a forward zone. Zones and forward zones together can contain at most 19 names.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string $networkID,
        string $regionCode,
        array $forwardZones = [],
        array $forwarders = [],
        array $zones = [],
        RequestOptions|array|null $requestOptions = null,
    ): DNSServerNewResponse;

    /**
     * @api
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): DNSServerGetResponse;

    /**
     * @api
     *
     * @param string $id identifies the resource
     * @param list<DNSForwardZone|DNSForwardZoneShape> $forwardZones Zones whose queries go to resolvers on the Network. These zones cannot overlap each other, served zones, or `private.telnyxcompute.com`. Zones and forward zones together can contain at most 19 names. Forward-zone resolvers must accept DNS over TCP port 53.
     * @param list<string> $forwarders Up to three IPv4 resolvers reachable through the Network for names outside the served and forwarded zones. An omitted or empty list uses public upstream resolvers instead. Loopback, unspecified, multicast, link-local, and DNS server addresses in `172.27.240.0/21` are not allowed.
     * @param string $name A name for the DNS server. The name cannot contain only whitespace.
     * @param list<string> $zones Additional zones besides `private.telnyxcompute.com`, which every server serves. Names are lowercased without a trailing dot. Zones cannot repeat, nest, or overlap the built-in zone or a forward zone. Zones and forward zones together can contain at most 19 names.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?array $forwardZones = null,
        ?array $forwarders = null,
        ?string $name = null,
        ?array $zones = null,
        RequestOptions|array|null $requestOptions = null,
    ): DNSServerUpdateResponse;

    /**
     * @api
     *
     * @param Filter|FilterShape $filter Consolidated filter parameter (deepObject style). Originally: filter[network_id]
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<DNSServer>
     *
     * @throws APIException
     */
    public function list(
        Filter|array|null $filter = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): DNSServerDeleteResponse;
}
