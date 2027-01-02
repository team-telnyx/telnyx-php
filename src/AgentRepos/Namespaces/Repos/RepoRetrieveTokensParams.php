<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\RepoRetrieveTokensParams\State;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Lists the tokens of one repository, filtered by state. The plaintext of a token is never part of any answer. The matching list is ordered by created_at, newest first, and returned as one page of the page-numbered pagination.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveTokens()
 *
 * @phpstan-type RepoRetrieveTokensParamsShape = array{
 *   namespace: string,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   state?: null|State|value-of<State>,
 * }
 */
final class RepoRetrieveTokensParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveTokensParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * The 1-based page number to answer; the default is 1. page is also accepted as the plain spelling page.
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * The page size, an integer from 1 to 100; the default is 30. per_page is also accepted as the plain spelling.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * Which tokens to list: active (the default), expired, revoked or all, judged at the time of the request.
     *
     * @var value-of<State>|null $state
     */
    #[Optional(enum: State::class)]
    public ?string $state;

    /**
     * `new RepoRetrieveTokensParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveTokensParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveTokensParams)->withNamespace(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param State|value-of<State>|null $state
     */
    public static function with(
        string $namespace,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        State|string|null $state = null,
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;

        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $state && $self['state'] = $state;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * The 1-based page number to answer; the default is 1. page is also accepted as the plain spelling page.
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * The page size, an integer from 1 to 100; the default is 30. per_page is also accepted as the plain spelling.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Which tokens to list: active (the default), expired, revoked or all, judged at the time of the request.
     *
     * @param State|value-of<State> $state
     */
    public function withState(State|string $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }
}
