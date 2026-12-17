<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams\Direction;
use Telnyx\AgentRepos\Namespaces\Repos\RepoListParams\Sort;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One page of one namespace's repositories. The order and the matching repositories come from the sort, direction and search query parameters; the page continues from the cursor query parameter.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::list()
 *
 * @phpstan-type RepoListParamsShape = array{
 *   cursor?: string|null,
 *   direction?: null|Direction|value-of<Direction>,
 *   limit?: int|null,
 *   search?: string|null,
 *   sort?: null|Sort|value-of<Sort>,
 * }
 */
final class RepoListParams implements BaseModel
{
    /** @use SdkModel<RepoListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Opaque continuation token from a previous page's meta.next_cursor; the page starts with the first repository named after the cursor's repository.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * The order of the sort field: asc or desc.
     *
     * @var value-of<Direction>|null $direction
     */
    #[Optional(enum: Direction::class)]
    public ?string $direction;

    /**
     * Page size; must be an integer between 1 and 200.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Keep only the repositories whose name or description contains this text.
     */
    #[Optional]
    public ?string $search;

    /**
     * The field the page is ordered by. The order within one sort value is by name.
     *
     * @var value-of<Sort>|null $sort
     */
    #[Optional(enum: Sort::class)]
    public ?string $sort;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Direction|value-of<Direction>|null $direction
     * @param Sort|value-of<Sort>|null $sort
     */
    public static function with(
        ?string $cursor = null,
        Direction|string|null $direction = null,
        ?int $limit = null,
        ?string $search = null,
        Sort|string|null $sort = null,
    ): self {
        $self = new self;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $direction && $self['direction'] = $direction;
        null !== $limit && $self['limit'] = $limit;
        null !== $search && $self['search'] = $search;
        null !== $sort && $self['sort'] = $sort;

        return $self;
    }

    /**
     * Opaque continuation token from a previous page's meta.next_cursor; the page starts with the first repository named after the cursor's repository.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * The order of the sort field: asc or desc.
     *
     * @param Direction|value-of<Direction> $direction
     */
    public function withDirection(Direction|string $direction): self
    {
        $self = clone $this;
        $self['direction'] = $direction;

        return $self;
    }

    /**
     * Page size; must be an integer between 1 and 200.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Keep only the repositories whose name or description contains this text.
     */
    public function withSearch(string $search): self
    {
        $self = clone $this;
        $self['search'] = $search;

        return $self;
    }

    /**
     * The field the page is ordered by. The order within one sort value is by name.
     *
     * @param Sort|value-of<Sort> $sort
     */
    public function withSort(Sort|string $sort): self
    {
        $self = clone $this;
        $self['sort'] = $sort;

        return $self;
    }
}
