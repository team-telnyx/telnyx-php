<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialDeleteParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialListParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface FederatedCredentialsRawContract
{
    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param array<string,mixed>|FederatedCredentialCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountFederatedCredentialResponse>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|FederatedCredentialCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the service account's ID
     * @param array<string,mixed>|FederatedCredentialListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<ServiceAccountFederatedCredential>>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|FederatedCredentialListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $credentialID the federated credential's ID
     * @param array<string,mixed>|FederatedCredentialDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountFederatedCredentialResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $credentialID,
        array|FederatedCredentialDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
