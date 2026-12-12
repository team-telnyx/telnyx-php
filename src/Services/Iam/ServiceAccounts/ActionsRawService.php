<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\ActionsRawContract;

/**
 * Principals for workloads, such as servers, pipelines, and integrations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ActionsRawService implements ActionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Sets a service account to `inactive` and deactivates every active token it holds, so none of them authenticates until the service account is enabled and each token is activated again.
     *
     * Its action is `service_accounts.disable`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/service_accounts/%1$s/actions/disable', $id],
            options: $requestOptions,
            convert: IamServiceAccountResponse::class,
        );
    }

    /**
     * @api
     *
     * Sets a service account back to `active`. Its tokens keep their status, so a token that was deactivated, including by `POST /v2/iam/service_accounts/{id}/actions/disable`, stays `inactive` until it is activated.
     *
     * Its action is `service_accounts.enable`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamServiceAccountResponse>
     *
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/service_accounts/%1$s/actions/enable', $id],
            options: $requestOptions,
            convert: IamServiceAccountResponse::class,
        );
    }
}
