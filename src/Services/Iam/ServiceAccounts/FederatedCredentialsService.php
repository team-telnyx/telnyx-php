<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams\Type;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\FederatedCredentialsContract;

/**
 * Which workloads outside Telnyx, such as a GitHub Actions workflow, act as a service account with the token their own platform signs.
 *
 * @phpstan-import-type ServiceAccountFederatedCredentialGitHubParamsShape from \Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class FederatedCredentialsService implements FederatedCredentialsContract
{
    /**
     * @api
     */
    public FederatedCredentialsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new FederatedCredentialsRawService($client);
    }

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
     * @param ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape $params the GitHub Actions workflow runs a federated credential of type `github` names
     * @param Type|value-of<Type> $type the platform that signs the workloads' tokens
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $id,
        ServiceAccountFederatedCredentialGitHubParams|array $params,
        Type|string $type,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountFederatedCredentialResponse {
        $params1 = ['params' => $params, 'type' => $type];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($id, params: $params1, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists a service account's federated credentials.
     *
     * Its action is `service_accounts.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<ServiceAccountFederatedCredential>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes a federated credential. Tokens of the workloads it named no longer authenticate as the service account, unless another of its federated credentials names them.
     *
     * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $credentialID the federated credential's ID
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $credentialID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountFederatedCredentialResponse {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($credentialID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
