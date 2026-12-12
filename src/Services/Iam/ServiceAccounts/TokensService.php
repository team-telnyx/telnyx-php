<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\ServiceAccounts;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountToken;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams\FilterStatus;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\ServiceAccounts\TokensContract;
use Telnyx\Services\Iam\ServiceAccounts\Tokens\ActionsService;

/**
 * The credentials a service account authenticates with.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TokensService implements TokensContract
{
    /**
     * @api
     */
    public TokensRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TokensRawService($client);
        $this->actions = new ActionsService($client);
    }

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
     * @param string $name the token's name, unique among the service account's tokens
     * @param \DateTimeInterface|Omitted|null $expiresAt When the token expires, in the future. Leave it out for a token that never expires. When IAM lifetime enforcement applies, creation requires an explicit expiry within service_account_token_rules.max_lifetime_days from creation. Existing tokens are not rewritten.
     * @param list<string> $tags up to 10 labels for grouping and filtering tokens, each up to 150 characters
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $id,
        string $name,
        \DateTimeInterface|Omitted|null $expiresAt = Omitted::VALUE,
        ?array $tags = null,
        RequestOptions|array|null $requestOptions = null,
    ): TokenNewResponse {
        $params = array_filter(
            [
                'name' => $name,
                'expiresAt' => $expiresAt,
                'tags' => $tags ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one token of a service account, without its value.
     *
     * Its action is `service_account_tokens.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $tokenID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($tokenID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Changes a token's name, its tags, or both. A field left out keeps its value. The service account must be active.
     *
     * Its action is `service_account_tokens.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID path param: The token's ID, starting with `SAT`
     * @param string $id path param: The service account's ID
     * @param string $name body param: The token's name, unique among the service account's tokens
     * @param list<string> $tags body param: Up to 10 labels for grouping and filtering tokens, each up to 150 characters
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $tokenID,
        string $id,
        ?string $name = null,
        ?array $tags = null,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse {
        $params = array_filter(
            [
                'id' => $id,
                'name' => $name ?? Omitted::VALUE,
                'tags' => $tags ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($tokenID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists a service account's tokens, newest first, without their values. Deleted tokens are not listed.
     *
     * Its action is `service_account_tokens.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the service account's ID
     * @param string $filterNameContains keeps the tokens whose name contains this text, without regard to case
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus Keeps the tokens with these statuses. One value, or several separated by commas.
     * @param list<string> $filterTagsOverlaps Keeps the tokens with at least one of these tags. Repeat the parameter for each tag.
     * @param bool $filterUsed `true` keeps the tokens that have authenticated a request, and `false` the tokens never used
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<ServiceAccountToken>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        ?string $filterNameContains = null,
        ?array $filterStatus = null,
        ?array $filterTagsOverlaps = null,
        ?bool $filterUsed = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterNameContains' => $filterNameContains ?? Omitted::VALUE,
                'filterStatus' => $filterStatus ?? Omitted::VALUE,
                'filterTagsOverlaps' => $filterTagsOverlaps ?? Omitted::VALUE,
                'filterUsed' => $filterUsed ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes a token. A deleted token no longer authenticates and cannot be activated again.
     *
     * Its action is `service_account_tokens.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $tokenID the token's ID, starting with `SAT`
     * @param string $id the service account's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $tokenID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): ServiceAccountTokenResponse {
        $params = ['id' => $id];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($tokenID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
