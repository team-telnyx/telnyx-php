<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AgentRepos;

use Telnyx\AgentRepos\Usage\UsageGetOperationsResponse;
use Telnyx\AgentRepos\Usage\UsageListResponse;
use Telnyx\AgentRepos\Usage\UsageRetrieveOperationsParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface UsageRawContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UsageListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|UsageRetrieveOperationsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UsageGetOperationsResponse>
     *
     * @throws APIException
     */
    public function retrieveOperations(
        array|UsageRetrieveOperationsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
