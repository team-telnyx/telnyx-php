<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\APIKeys;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScopeResponse;
use Telnyx\Iam\APIKeys\Scopes\ScopeCreateParams\Effect;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ScopesContract
{
    /**
     * @api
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
    ): APIKeyScopeResponse;

    /**
     * @api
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
    ): APIKeyScopeResponse;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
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
    ): APIKeyScopeResponse;
}
