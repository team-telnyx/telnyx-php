<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\ServiceAccounts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountToken;
use Telnyx\Iam\ServiceAccounts\Tokens\ServiceAccountTokenResponse;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams\FilterStatus;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface TokensContract
{
    /**
     * @api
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
    ): TokenNewResponse;

    /**
     * @api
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
    ): ServiceAccountTokenResponse;

    /**
     * @api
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
    ): ServiceAccountTokenResponse;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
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
    ): ServiceAccountTokenResponse;
}
