<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountToken;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenCreateParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenDeleteParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams\FilterStatus;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenRetrieveParams;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\TokensRawContract;

/**
 * The credentials a service account authenticates with.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TokensRawService implements TokensRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a token for an active service account and returns its value in `token`. The value is shown only in this response, so store it when it is created. The workload sends it as `Authorization: Bearer <token>`. Once the organization has enabled IAM, the service account's roles decide each request it sends. A token without `expires_at` never expires.
     *
     * This endpoint takes an API key or a Mission Control Portal session, not an OAuth access token.
     *
     * Its action is `service_account_tokens.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param array{
     *   name: string, expiresAt?: \DateTimeInterface|null, tags?: list<string>
     * }|TokenCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TokenNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|TokenCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/service_accounts/%1$s/tokens', $id],
            body: (object) $parsed,
            options: $options,
            convert: TokenNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns one token of a service account, without its value.
     *
     * Its action is `service_account_tokens.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array{id: string}|TokenRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $tokenID,
        array|TokenRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/service_accounts/%1$s/tokens/%2$s', $id, $tokenID],
            options: $options,
            convert: ServiceAccountTokenResponse::class,
        );
    }

    /**
     * @api
     *
     * Changes a token's name, its tags, or both. A field left out keeps its value. The service account must be active.
     *
     * Its action is `service_account_tokens.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID path param: The token's ID, starting with `SAT`
     * @param array{
     *   id: string, name?: string, tags?: list<string>
     * }|TokenUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function update(
        string $tokenID,
        array|TokenUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['iam/service_accounts/%1$s/tokens/%2$s', $id, $tokenID],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ServiceAccountTokenResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists a service account's tokens, newest first, without their values. Deleted tokens are not listed.
     *
     * Its action is `service_account_tokens.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param array{
     *   filterNameContains?: string,
     *   filterStatus?: list<FilterStatus|value-of<FilterStatus>>,
     *   filterTagsOverlaps?: list<string>,
     *   filterUsed?: bool,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|TokenListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<ServiceAccountToken>>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|TokenListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/service_accounts/%1$s/tokens', $id],
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterNameContains' => 'filter[name][contains]',
                    'filterStatus' => 'filter[status]',
                    'filterTagsOverlaps' => 'filter[tags][overlaps]',
                    'filterUsed' => 'filter[used]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: ServiceAccountToken::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes a token. A deleted token no longer authenticates and cannot be activated again.
     *
     * Its action is `service_account_tokens.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param array{id: string}|TokenDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServiceAccountTokenResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $tokenID,
        array|TokenDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TokenDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/service_accounts/%1$s/tokens/%2$s', $id, $tokenID],
            options: $options,
            convert: ServiceAccountTokenResponse::class,
        );
    }
}
