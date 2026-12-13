<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\APIKeys;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\APIKeys\ActionsRawContract;

/**
 * The API keys of every user of the organization, the owner's included.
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
     * Sets an API key of any user of the organization to `active`, so it authenticates again. An expired key cannot be activated and answers `422`.
     *
     * Its action is `organization_api_keys.activate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamAPIKeyResponse>
     *
     * @throws APIException
     */
    public function activate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/api_keys/%1$s/actions/activate', $id],
            options: $requestOptions,
            convert: IamAPIKeyResponse::class,
        );
    }

    /**
     * @api
     *
     * Sets an API key of any user of the organization to `inactive`, so it stops authenticating until it is activated again. An expired key answers `422`.
     *
     * Its action is `organization_api_keys.deactivate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamAPIKeyResponse>
     *
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/api_keys/%1$s/actions/deactivate', $id],
            options: $requestOptions,
            convert: IamAPIKeyResponse::class,
        );
    }
}
