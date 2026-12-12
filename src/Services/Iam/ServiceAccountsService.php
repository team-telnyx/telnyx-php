<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\IamServiceAccount;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\Iam\ServiceAccounts\ServiceAccountListParams\FilterStatus;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccountsContract;
use Telnyx\Services\Iam\ServiceAccounts\ActionsService;
use Telnyx\Services\Iam\ServiceAccounts\FederatedCredentialsService;
use Telnyx\Services\Iam\ServiceAccounts\TokensService;

/**
 * Principals for workloads, such as servers, pipelines, and integrations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ServiceAccountsService implements ServiceAccountsContract
{
    /**
     * @api
     */
    public ServiceAccountsRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @api
     */
    public TokensService $tokens;

    /**
     * @api
     */
    public FederatedCredentialsService $federatedCredentials;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ServiceAccountsRawService($client);
        $this->actions = new ActionsService($client);
        $this->tokens = new TokensService($client);
        $this->federatedCredentials = new FederatedCredentialsService($client);
    }

    /**
     * @api
     *
     * Creates a service account, a principal for a workload such as a server, a pipeline, or an integration. It starts `active` and authenticates with tokens of its own, created at `POST /v2/iam/service_accounts/{id}/tokens`. Give it roles with `POST /v2/iam/grants`.
     *
     * Its action is `service_accounts.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $name the service account's name, unique among the organization's service accounts
     * @param string|Omitted|null $description what the service account is for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string|Omitted|null $description = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IamServiceAccountResponse {
        $params = array_filter(
            ['name' => $name, 'description' => $description],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one of the organization's service accounts.
     *
     * Its action is `service_accounts.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamServiceAccountResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Changes a service account's name, its description, or both. A field left out keeps its value.
     *
     * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param string|Omitted|null $description what the service account is for
     * @param string $name the service account's name, unique among the organization's service accounts
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string|Omitted|null $description = Omitted::VALUE,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamServiceAccountResponse {
        $params = array_filter(
            ['description' => $description, 'name' => $name ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the organization's service accounts, newest first. Deleted service accounts are not listed.
     *
     * Its action is `service_accounts.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $filterNameContains keeps the service accounts whose name contains this text, without regard to case
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus Keeps the service accounts with these statuses. One value, or several separated by commas.
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamServiceAccount>
     *
     * @throws APIException
     */
    public function list(
        ?string $filterNameContains = null,
        ?array $filterStatus = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterNameContains' => $filterNameContains ?? Omitted::VALUE,
                'filterStatus' => $filterStatus ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes a service account and every token it holds. A deleted service account is no longer listed, and its tokens no longer authenticate.
     *
     * Its action is `service_accounts.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamServiceAccountResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
