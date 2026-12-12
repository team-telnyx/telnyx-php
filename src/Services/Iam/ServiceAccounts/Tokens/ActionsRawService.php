<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts\Tokens;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\ServiceAccounts\Tokens\Actions\ActionActivateParams;
use Telnyx\Iam\ServiceAccounts\Tokens\Actions\ActionDeactivateParams;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\Tokens\ActionsRawContract;

/**
 * The credentials a service account authenticates with.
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
     * Sets a token to `active`. The service account must be active. A token authenticates while it is `active`, its service account is `active`, and it has not expired.
     *
     * Its action is `service_account_tokens.activate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array{id: string}|ActionActivateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function activate(
        string $tokenID,
        array|ActionActivateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionActivateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'iam/service_accounts/%1$s/tokens/%2$s/actions/activate', $id, $tokenID,
            ],
            options: $options,
            convert: ServiceAccountTokenResponse::class,
        );
    }

    /**
     * @api
     *
     * Sets a token to `inactive`, so it stops authenticating until it is activated again. The service account must be active. To stop every token of a service account at once, disable the service account.
     *
     * Its action is `service_account_tokens.deactivate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array{id: string}|ActionDeactivateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function deactivate(
        string $tokenID,
        array|ActionDeactivateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionDeactivateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'iam/service_accounts/%1$s/tokens/%2$s/actions/deactivate',
                $id,
                $tokenID,
            ],
            options: $options,
            convert: ServiceAccountTokenResponse::class,
        );
    }
}
