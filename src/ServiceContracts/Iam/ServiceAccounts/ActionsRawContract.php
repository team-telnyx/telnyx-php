<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsRawContract
{
    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
