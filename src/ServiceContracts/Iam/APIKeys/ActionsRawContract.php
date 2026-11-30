<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\APIKeys;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsRawContract
{
    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamAPIKeyResponse>
     *
     * @throws APIException
     */
    public function activate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamAPIKeyResponse>
     *
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
