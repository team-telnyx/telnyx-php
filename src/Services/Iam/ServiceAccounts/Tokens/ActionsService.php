<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts\Tokens;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\Tokens\ActionsContract;

/**
 * The credentials a service account authenticates with.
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
     * Sets a token to `active`. The service account must be active. A token authenticates while it is `active`, its service account is `active`, and it has not expired.
     *
     * Its action is `service_account_tokens.activate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function activate(
        string $tokenID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->activate($tokenID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Sets a token to `inactive`, so it stops authenticating until it is activated again. The service account must be active. To stop every token of a service account at once, disable the service account.
     *
     * Its action is `service_account_tokens.deactivate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deactivate(
        string $tokenID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deactivate($tokenID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
