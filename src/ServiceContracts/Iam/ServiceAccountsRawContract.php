<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\IamServiceAccount;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\Iam\ServiceAccounts\ServiceAccountCreateParams;
use Telnyx\Iam\ServiceAccounts\ServiceAccountListParams;
use Telnyx\Iam\ServiceAccounts\ServiceAccountUpdateParams;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ServiceAccountsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|ServiceAccountCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function create(
        array|ServiceAccountCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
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
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param array<string,mixed>|ServiceAccountUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|ServiceAccountUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ServiceAccountListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamServiceAccount>>
     *
     * @throws APIException
     */
    public function list(
        array|ServiceAccountListParams $params,
        RequestOptions|array|null $requestOptions = null,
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
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
