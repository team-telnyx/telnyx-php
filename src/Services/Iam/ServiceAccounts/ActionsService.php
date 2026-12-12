<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\IamServiceAccountResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\ActionsContract;

/**
 * Principals for workloads, such as servers, pipelines, and integrations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ActionsService implements ActionsContract
{
    /**
     * @api
     */
    public ActionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ActionsRawService($client);
    }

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
     * @throws APIException
     */
    public function disable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamServiceAccountResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->disable($id, requestOptions: $requestOptions);

        return $response->parse();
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
     * @throws APIException
     */
    public function enable(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamServiceAccountResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enable($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
