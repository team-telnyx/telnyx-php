<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\APIKeys;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScope;
use Telnyx\Iam\APIKeys\Scopes\APIKeyScopeResponse;
use Telnyx\Iam\APIKeys\Scopes\ScopeCreateParams;
use Telnyx\Iam\APIKeys\Scopes\ScopeCreateParams\Effect;
use Telnyx\Iam\APIKeys\Scopes\ScopeDeleteParams;
use Telnyx\Iam\APIKeys\Scopes\ScopeListParams;
use Telnyx\Iam\APIKeys\Scopes\ScopeUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\APIKeys\ScopesRawContract;

/**
 * Statements on one API key that narrow what it may do.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ScopesRawService implements ScopesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   actions: list<string>, effect?: Effect|value-of<Effect>
     * }|ScopeCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKeyScopeResponse>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|ScopeCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScopeCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/api_keys/%1$s/scopes', $id],
            body: (object) $parsed,
            options: $options,
            convert: APIKeyScopeResponse::class,
        );
    }

    /**
     * @api
     *
     * Replaces a scope statement's effect and actions. Both are required. A change applies to new requests within five seconds.
     *
     * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $scopeID path param: The scope statement's ID
     * @param array{
     *   id: string,
     *   actions: list<string>,
     *   effect: ScopeUpdateParams\Effect|value-of<ScopeUpdateParams\Effect>,
     * }|ScopeUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKeyScopeResponse>
     *
     * @throws APIException
     */
    public function update(
        string $scopeID,
        array|ScopeUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScopeUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['iam/api_keys/%1$s/scopes/%2$s', $id, $scopeID],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: APIKeyScopeResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the scope statements of an API key, oldest first. A key without scope statements may do everything its user may do.
     *
     * Its action is `organization_api_keys.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the API key's ID, starting with `KEY`
     * @param array{pageNumber?: int, pageSize?: int}|ScopeListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<APIKeyScope>>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|ScopeListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScopeListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/api_keys/%1$s/scopes', $id],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: APIKeyScope::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes one scope statement. A key left without scope statements is no longer narrowed.
     *
     * Its action is `organization_api_keys.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $scopeID the scope statement's ID
     * @param array{id: string}|ScopeDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKeyScopeResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $scopeID,
        array|ScopeDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScopeDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/api_keys/%1$s/scopes/%2$s', $id, $scopeID],
            options: $options,
            convert: APIKeyScopeResponse::class,
        );
    }
}
