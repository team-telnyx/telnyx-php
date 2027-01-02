<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Storage\StorageCreateParams;
use Telnyx\AgentRepos\Storage\StorageListResponse;
use Telnyx\AgentRepos\Storage\StorageNewResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StorageRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|StorageCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<StorageNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|StorageCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<StorageListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAll(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
