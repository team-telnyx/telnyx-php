<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\APIKeys;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\APIKeys\ActionsContract;

/**
 * The API keys of every user of the organization, the owner's included.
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
     * Sets an API key of any user of the organization to `active`, so it authenticates again. An expired key cannot be activated and answers `422`.
     *
     * Its action is `organization_api_keys.activate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function activate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamAPIKeyResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->activate($id, requestOptions: $requestOptions);

        return $response->parse();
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
     * @throws APIException
     */
    public function deactivate(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamAPIKeyResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deactivate($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
