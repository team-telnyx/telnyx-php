<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\IamExplainParams;
use Telnyx\Iam\IamExplainResponse;
use Telnyx\Iam\IamGetAccessLogsResponse;
use Telnyx\Iam\IamRetrieveAccessLogsParams;
use Telnyx\Iam\IamSimulateParams;
use Telnyx\Iam\IamSimulateResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface IamRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|IamExplainParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamExplainResponse>
     *
     * @throws APIException
     */
    public function explain(
        array|IamExplainParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|IamRetrieveAccessLogsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamGetAccessLogsResponse>
     *
     * @throws APIException
     */
    public function retrieveAccessLogs(
        array|IamRetrieveAccessLogsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|IamSimulateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamSimulateResponse>
     *
     * @throws APIException
     */
    public function simulate(
        array|IamSimulateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
