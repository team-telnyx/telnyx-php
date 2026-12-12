<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenListParams\FilterStatus;

/**
 * Lists a service account's tokens, newest first, without their values. Deleted tokens are not listed.
 *
 * Its action is `service_account_tokens.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccounts\TokensService::list()
 *
 * @phpstan-type TokenListParamsShape = array{
 *   filterNameContains?: string|null,
 *   filterStatus?: list<FilterStatus|value-of<FilterStatus>>|null,
 *   filterTagsOverlaps?: list<string>|null,
 *   filterUsed?: bool|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 * }
 */
final class TokenListParams implements BaseModel
{
    /** @use SdkModel<TokenListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Keeps the tokens whose name contains this text, without regard to case.
     */
    #[Optional]
    public ?string $filterNameContains;

    /**
     * Keeps the tokens with these statuses. One value, or several separated by commas.
     *
     * @var list<value-of<FilterStatus>>|null $filterStatus
     */
    #[Optional(list: FilterStatus::class)]
    public ?array $filterStatus;

    /**
     * Keeps the tokens with at least one of these tags. Repeat the parameter for each tag.
     *
     * @var list<string>|null $filterTagsOverlaps
     */
    #[Optional(list: 'string')]
    public ?array $filterTagsOverlaps;

    /**
     * `true` keeps the tokens that have authenticated a request, and `false` the tokens never used.
     */
    #[Optional]
    public ?bool $filterUsed;

    /**
     * The page to return, counting from 1.
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * The number of results per page.
     */
    #[Optional]
    public ?int $pageSize;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<FilterStatus|value-of<FilterStatus>>|null $filterStatus
     * @param list<string>|null $filterTagsOverlaps
     */
    public static function with(
        ?string $filterNameContains = null,
        ?array $filterStatus = null,
        ?array $filterTagsOverlaps = null,
        ?bool $filterUsed = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $filterNameContains && $self['filterNameContains'] = $filterNameContains;
        null !== $filterStatus && $self['filterStatus'] = $filterStatus;
        null !== $filterTagsOverlaps && $self['filterTagsOverlaps'] = $filterTagsOverlaps;
        null !== $filterUsed && $self['filterUsed'] = $filterUsed;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Keeps the tokens whose name contains this text, without regard to case.
     */
    public function withFilterNameContains(string $filterNameContains): self
    {
        $self = clone $this;
        $self['filterNameContains'] = $filterNameContains;

        return $self;
    }

    /**
     * Keeps the tokens with these statuses. One value, or several separated by commas.
     *
     * @param list<FilterStatus|value-of<FilterStatus>> $filterStatus
     */
    public function withFilterStatus(array $filterStatus): self
    {
        $self = clone $this;
        $self['filterStatus'] = $filterStatus;

        return $self;
    }

    /**
     * Keeps the tokens with at least one of these tags. Repeat the parameter for each tag.
     *
     * @param list<string> $filterTagsOverlaps
     */
    public function withFilterTagsOverlaps(array $filterTagsOverlaps): self
    {
        $self = clone $this;
        $self['filterTagsOverlaps'] = $filterTagsOverlaps;

        return $self;
    }

    /**
     * `true` keeps the tokens that have authenticated a request, and `false` the tokens never used.
     */
    public function withFilterUsed(bool $filterUsed): self
    {
        $self = clone $this;
        $self['filterUsed'] = $filterUsed;

        return $self;
    }

    /**
     * The page to return, counting from 1.
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * The number of results per page.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }
}
