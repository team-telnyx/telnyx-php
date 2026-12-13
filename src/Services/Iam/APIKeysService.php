<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatus;
use Telnyx\Iam\APIKeys\APIKeyListParams\FilterStatusNe;
use Telnyx\Iam\APIKeys\IamAPIKey;
use Telnyx\Iam\APIKeys\IamAPIKeyResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\APIKeysContract;
use Telnyx\Services\Iam\APIKeys\ActionsService;
use Telnyx\Services\Iam\APIKeys\ScopesService;

/**
 * The API keys of every user of the organization, the owner's included.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class APIKeysService implements APIKeysContract
{
    /**
     * @api
     */
    public APIKeysRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @api
     */
    public ScopesService $scopes;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new APIKeysRawService($client);
        $this->actions = new ActionsService($client);
        $this->scopes = new ScopesService($client);
    }

    /**
     * @api
     *
     * Lists the API keys of every user of the organization, the owner's included, newest first, with each key's user, status, and when it was last used. Deleted keys and the keys of blocked users are not listed. API keys are created in Mission Control Portal or at `POST /v2/api_keys`, and a key's value is never returned here.
     *
     * Its action is `organization_api_keys.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus Keeps the keys with these statuses. One value, or several separated by commas.
     * @param FilterStatusNe|value-of<FilterStatusNe> $filterStatusNe leaves out the keys with this status
     * @param string $filterUserID keeps the keys of this user
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamAPIKey>
     *
     * @throws APIException
     */
    public function list(
        ?array $filterStatus = null,
        FilterStatusNe|string|null $filterStatusNe = null,
        ?string $filterUserID = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterStatus' => $filterStatus ?? Omitted::VALUE,
                'filterStatusNe' => $filterStatusNe ?? Omitted::VALUE,
                'filterUserID' => $filterUserID ?? Omitted::VALUE,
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
     * Deletes an API key of any user of the organization, which revokes it for good. The response shows the key as it was just before the deletion.
     *
     * Its action is `organization_api_keys.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamAPIKeyResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
