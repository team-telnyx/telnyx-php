<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\APIKeys;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScopeResponse;
use Telnyx\Iam\APIKeys\Scopes\ScopeCreateParams\Effect;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\APIKeys\ScopesContract;

/**
 * Statements on one API key that narrow what it may do.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ScopesService implements ScopesContract
{
    /**
     * @api
     */
    public ScopesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ScopesRawService($client);
    }

    /**
     * @api
     *
     * Adds one scope statement to an API key of any user of the organization, the owner's own keys included. A scope narrows what the key may do and never adds to it. A request with the key needs an allow from the user's roles and an allow from the scope, and a deny in the scope refuses its actions. For the organization owner, who holds no roles, the scope alone narrows the key.
     *
     * A scope statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number_order.*`, or `*`. Scopes apply only while the organization has enabled IAM. While IAM is disabled, a scoped key does whatever its user may do. A change applies to new requests within five seconds.
     *
     * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param list<string> $actions Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param Effect|value-of<Effect> $effect whether the statement allows or denies its actions to the key
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array $actions,
        Effect|string $effect = 'allow',
        RequestOptions|array|null $requestOptions = null,
    ): APIKeyScopeResponse {
        $params = ['actions' => $actions, 'effect' => $effect];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces a scope statement's effect and actions. Both are required. A change applies to new requests within five seconds.
     *
     * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $scopeID path param: The scope statement's ID
     * @param string $id path param: The API key's ID, starting with `KEY`
     * @param list<string> $actions Body param: Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param \Telnyx\Iam\APIKeys\Scopes\ScopeUpdateParams\Effect|value-of<\Telnyx\Iam\APIKeys\Scopes\ScopeUpdateParams\Effect> $effect body param: Whether the statement allows or denies its actions to the key
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $scopeID,
        string $id,
        array $actions,
        \Telnyx\Iam\APIKeys\Scopes\ScopeUpdateParams\Effect|string $effect,
        RequestOptions|array|null $requestOptions = null,
    ): APIKeyScopeResponse {
        $params = ['id' => $id, 'actions' => $actions, 'effect' => $effect];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($scopeID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the scope statements of an API key, oldest first. A key without scope statements may do everything its user may do.
     *
     * Its action is `organization_api_keys.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<APIKeyScope>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes one scope statement. A key left without scope statements is no longer narrowed.
     *
     * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $scopeID the scope statement's ID
     * @param string $id the API key's ID, starting with `KEY`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $scopeID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): APIKeyScopeResponse {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($scopeID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
