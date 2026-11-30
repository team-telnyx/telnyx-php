<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\DNSServers\DNSForwardZone;
use Telnyx\DNSServers\DNSServer;
use Telnyx\DNSServers\DNSServerCreateParams;
use Telnyx\DNSServers\DNSServerDeleteResponse;
use Telnyx\DNSServers\DNSServerGetResponse;
use Telnyx\DNSServers\DNSServerListParams;
use Telnyx\DNSServers\DNSServerListParams\Filter;
use Telnyx\DNSServers\DNSServerNewResponse;
use Telnyx\DNSServers\DNSServerUpdateParams;
use Telnyx\DNSServers\DNSServerUpdateResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\DNSServersRawContract;

/**
 * DNS servers resolve private names and forward queries through a Network.
 *
 * @phpstan-import-type FilterShape from \Telnyx\DNSServers\DNSServerListParams\Filter
 * @phpstan-import-type DNSForwardZoneShape from \Telnyx\DNSServers\DNSForwardZone
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class DNSServersRawService implements DNSServersRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a DNS server on a Network and queues deployment. Every server serves `private.telnyxcompute.com` plus its additional zones. Names outside served and forwarded zones go to the configured forwarders, or to public resolvers when forwarders are empty. Poll the server until its status is `provisioned` before use.
     *
     * @param array{
     *   name: string,
     *   networkID: string,
     *   regionCode: string,
     *   forwardZones?: list<DNSForwardZone|DNSForwardZoneShape>,
     *   forwarders?: list<string>,
     *   zones?: list<string>,
     * }|DNSServerCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DNSServerNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|DNSServerCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DNSServerCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'dns_servers',
            body: (object) $parsed,
            options: $options,
            convert: DNSServerNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns the DNS server configuration, address, and deployment status. A server outside the account returns HTTP 404.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DNSServerGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['dns_servers/%1$s', $id],
            options: $requestOptions,
            convert: DNSServerGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Updates the name, zones, forwarders, or forward zones and queues deployment. Each supplied list replaces the stored list. Send an empty object `{}` to retry a failed deployment with the stored configuration. Updates require status `provisioned` or `failed`. The Network and region cannot change.
     *
     * @param string $id identifies the resource
     * @param array{
     *   forwardZones?: list<DNSForwardZone|DNSForwardZoneShape>,
     *   forwarders?: list<string>,
     *   name?: string,
     *   zones?: list<string>,
     * }|DNSServerUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DNSServerUpdateResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|DNSServerUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DNSServerUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['dns_servers/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: DNSServerUpdateResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a paginated list of DNS servers on the account. Filter by Network to find its resolvers.
     *
     * @param array{
     *   filter?: Filter|FilterShape, pageNumber?: int, pageSize?: int
     * }|DNSServerListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<DNSServer>>
     *
     * @throws APIException
     */
    public function list(
        array|DNSServerListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DNSServerListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'dns_servers',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: DNSServer::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Queues removal and returns the server with status `deleting`. The record disappears after removal completes. Deletion returns HTTP 409 if the server address is a Tailscale router's only advertised route. Add another route or delete that router first.
     *
     * @param string $id identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DNSServerDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['dns_servers/%1$s', $id],
            options: $requestOptions,
            convert: DNSServerDeleteResponse::class,
        );
    }
}
