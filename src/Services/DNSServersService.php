<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\DNSServers\DNSForwardZone;
use Telnyx\DNSServers\DNSServer;
use Telnyx\DNSServers\DNSServerDeleteResponse;
use Telnyx\DNSServers\DNSServerGetResponse;
use Telnyx\DNSServers\DNSServerListParams\Filter;
use Telnyx\DNSServers\DNSServerNewResponse;
use Telnyx\DNSServers\DNSServerUpdateResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\DNSServersContract;

/**
 * DNS servers resolve private names and forward queries through a Network.
 *
 * @phpstan-import-type FilterShape from \Telnyx\DNSServers\DNSServerListParams\Filter
 * @phpstan-import-type DNSForwardZoneShape from \Telnyx\DNSServers\DNSForwardZone
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class DNSServersService implements DNSServersContract
{
    /**
     * @api
     */
    public DNSServersRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new DNSServersRawService($client);
    }

    /**
     * @api
     *
     * Creates a DNS server on a Network and queues deployment. Every server serves `private.telnyxcompute.com` plus its additional zones. Names outside served and forwarded zones go to the configured forwarders, or to public resolvers when forwarders are empty. Poll the server until its status is `provisioned` before use.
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
    ): DNSServerNewResponse {
        $params = [
            'name' => $name,
            'networkID' => $networkID,
            'regionCode' => $regionCode,
            'forwardZones' => $forwardZones,
            'forwarders' => $forwarders,
            'zones' => $zones,
        ];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the DNS server configuration, address, and deployment status. A server outside the account returns HTTP 404.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): DNSServerGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates the name, zones, forwarders, or forward zones and queues deployment. Each supplied list replaces the stored list. Send an empty object `{}` to retry a failed deployment with the stored configuration. Updates require status `provisioned` or `failed`. The Network and region cannot change.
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
    ): DNSServerUpdateResponse {
        $params = array_filter(
            [
                'forwardZones' => $forwardZones ?? Omitted::VALUE,
                'forwarders' => $forwarders ?? Omitted::VALUE,
                'name' => $name ?? Omitted::VALUE,
                'zones' => $zones ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns a paginated list of DNS servers on the account. Filter by Network to find its resolvers.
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
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filter' => $filter ?? Omitted::VALUE,
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Queues removal and returns the server with status `deleting`. The record disappears after removal completes. Deletion returns HTTP 409 if the server address is a Tailscale router's only advertised route. Add another route or delete that router first.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): DNSServerDeleteResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
