<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\Tokens\Actions\ActionActivateParams;
use Telnyx\Iam\ServiceAccounts\Tokens\Actions\ActionDeactivateParams;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ActionsRawContract
{
    /**
     * @api
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array<string,mixed>|ActionActivateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function activate(
        string $tokenID,
        array|ActionActivateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array<string,mixed>|ActionDeactivateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function deactivate(
        string $tokenID,
        array|ActionDeactivateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
