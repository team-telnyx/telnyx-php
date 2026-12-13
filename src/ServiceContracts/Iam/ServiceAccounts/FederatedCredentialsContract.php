<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\FederatedCredentialCreateParams\Type;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type ServiceAccountFederatedCredentialGitHubParamsShape from \Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface FederatedCredentialsContract
{
    /**
     * @api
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
    ): ServiceAccountFederatedCredentialResponse;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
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
    ): ServiceAccountFederatedCredentialResponse;
}
