<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\DNSServers\DNSServer;
use Telnyx\DNSServers\DNSServerCreateParams;
use Telnyx\DNSServers\DNSServerDeleteResponse;
use Telnyx\DNSServers\DNSServerGetResponse;
use Telnyx\DNSServers\DNSServerListParams;
use Telnyx\DNSServers\DNSServerNewResponse;
use Telnyx\DNSServers\DNSServerUpdateParams;
use Telnyx\DNSServers\DNSServerUpdateResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface DNSServersRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|DNSServerCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DNSServerNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|DNSServerCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id identifies the resource
     * @param array<string,mixed>|DNSServerUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|DNSServerListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<DNSServer>>
     *
     * @throws APIException
     */
    public function list(
        array|DNSServerListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;
}
