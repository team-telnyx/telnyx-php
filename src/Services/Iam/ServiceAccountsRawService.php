<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\IamServiceAccount;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\Iam\ServiceAccounts\ServiceAccountCreateParams;
use Telnyx\Iam\ServiceAccounts\ServiceAccountListParams;
use Telnyx\Iam\ServiceAccounts\ServiceAccountListParams\FilterStatus;
use Telnyx\Iam\ServiceAccounts\ServiceAccountUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccountsRawContract;

/**
 * Principals for workloads, such as servers, pipelines, and integrations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ServiceAccountsRawService implements ServiceAccountsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a service account, a principal for a workload such as a server, a pipeline, or an integration. It starts `active` and authenticates with tokens of its own, created at `POST /v2/iam/service_accounts/{id}/tokens`. Give it roles with `POST /v2/iam/grants`.
     *
     * Its action is `service_accounts.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   name: string, description?: string|null
     * }|ServiceAccountCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function create(
        array|ServiceAccountCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ServiceAccountCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'iam/service_accounts',
            body: (object) $parsed,
            options: $options,
            convert: IamServiceAccountResponse::class,
        );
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
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/service_accounts/%1$s', $id],
            options: $requestOptions,
            convert: IamServiceAccountResponse::class,
        );
    }

    /**
     * @api
     *
     * Changes a service account's name, its description, or both. A field left out keeps its value.
     *
     * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param array{
     *   description?: string|null, name?: string
     * }|ServiceAccountUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = ServiceAccountUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['iam/service_accounts/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: IamServiceAccountResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the organization's service accounts, newest first. Deleted service accounts are not listed.
     *
     * Its action is `service_accounts.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   filterNameContains?: string,
     *   filterStatus?: list<FilterStatus|value-of<FilterStatus>>,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|ServiceAccountListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamServiceAccount>>
     *
     * @throws APIException
     */
    public function list(
        array|ServiceAccountListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ServiceAccountListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/service_accounts',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterNameContains' => 'filter[name][contains]',
                    'filterStatus' => 'filter[status]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: IamServiceAccount::class,
            page: DefaultFlatPagination::class,
        );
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
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/service_accounts/%1$s', $id],
            options: $requestOptions,
            convert: IamServiceAccountResponse::class,
        );
    }
}
