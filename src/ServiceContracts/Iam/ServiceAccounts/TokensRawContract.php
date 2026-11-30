<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountToken;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenCreateParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenDeleteParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenRetrieveParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenUpdateParams;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface TokensRawContract
{
    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param array<string,mixed>|TokenCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TokenNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|TokenCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array<string,mixed>|TokenRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $tokenID,
        array|TokenRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $tokenID path param: The token's ID, starting with `SAT`
     * @param array<string,mixed>|TokenUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function update(
        string $tokenID,
        array|TokenUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param array<string,mixed>|TokenListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<ServiceAccountToken>>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|TokenListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array<string,mixed>|TokenDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $tokenID,
        array|TokenDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
