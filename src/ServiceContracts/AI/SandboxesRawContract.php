<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI;

use Telnyx\AI\Sandboxes\Sandbox;
use Telnyx\AI\Sandboxes\SandboxCreateParams;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse;
use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse;
use Telnyx\AI\Sandboxes\SandboxListParams;
use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\AI\Sandboxes\SandboxRetrieveLogsParams;
use Telnyx\AI\Sandboxes\SandboxRetrieveMetricsParams;
use Telnyx\AI\Sandboxes\SandboxRetrieveWaitParams;
use Telnyx\AI\Sandboxes\SandboxTerminateParams;
use Telnyx\AI\Sandboxes\SandboxUpdateParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface SandboxesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|SandboxCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function create(
        array|SandboxCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function retrieve(
        string $sandboxID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array<string,mixed>|SandboxUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function update(
        string $sandboxID,
        array|SandboxUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SandboxListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<Sandbox>>
     *
     * @throws APIException
     */
    public function list(
        array|SandboxListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array<string,mixed>|SandboxRetrieveLogsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxGetLogsResponse>
     *
     * @throws APIException
     */
    public function retrieveLogs(
        string $sandboxID,
        array|SandboxRetrieveLogsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array<string,mixed>|SandboxRetrieveMetricsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxGetMetricsResponse>
     *
     * @throws APIException
     */
    public function retrieveMetrics(
        string $sandboxID,
        array|SandboxRetrieveMetricsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array<string,mixed>|SandboxRetrieveWaitParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function retrieveWait(
        string $sandboxID,
        array|SandboxRetrieveWaitParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array<string,mixed>|SandboxTerminateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function terminate(
        string $sandboxID,
        array|SandboxTerminateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
