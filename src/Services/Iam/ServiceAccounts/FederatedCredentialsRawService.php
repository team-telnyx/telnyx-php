<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams\Type;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialDeleteParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialListParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\FederatedCredentialsRawContract;

/**
 * Which workloads outside Telnyx, such as a GitHub Actions workflow, act as a service account with the token their own platform signs.
 *
 * @phpstan-import-type ServiceAccountFederatedCredentialGitHubParamsShape from \Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class FederatedCredentialsRawService implements FederatedCredentialsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Adds a federated credential to an active service account. A federated credential names GitHub Actions workflow runs of a repository. A token GitHub signs for one of those runs then authenticates as the service account, when its audience is `https://api.telnyx.com/v2/iam/service_accounts/{id}`, so the workload stores no Telnyx credential.
     *
     * This endpoint takes an API key or a Mission Control Portal session, not an OAuth access token.
     *
     * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param array{
     *   params: ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape,
     *   type: Type|value-of<Type>,
     * }|FederatedCredentialCreateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = FederatedCredentialCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/service_accounts/%1$s/federated_credentials', $id],
            body: (object) $parsed,
            options: $options,
            convert: ServiceAccountFederatedCredentialResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists a service account's federated credentials.
     *
     * Its action is `service_accounts.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param array{
     *   pageNumber?: int, pageSize?: int
     * }|FederatedCredentialListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = FederatedCredentialListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/service_accounts/%1$s/federated_credentials', $id],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: ServiceAccountFederatedCredential::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes a federated credential. Tokens of the workloads it named no longer authenticate as the service account, unless another of its federated credentials names them.
     *
     * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $credentialID the federated credential's ID
     * @param array{id: string}|FederatedCredentialDeleteParams $params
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
    ): BaseResponse {
        [$parsed, $options] = FederatedCredentialDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'iam/service_accounts/%1$s/federated_credentials/%2$s',
                $id,
                $credentialID,
            ],
            options: $options,
            convert: ServiceAccountFederatedCredentialResponse::class,
        );
    }
}
