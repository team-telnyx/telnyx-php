<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Lists the namespaces of the organization in ascending name order, one page at a time. Pass `meta.next_cursor` as `cursor` for the next page; an empty `next_cursor` marks the last page.
 *
 * @see Telnyx\Services\AgentRepos\NamespacesService::list()
 *
 * @phpstan-type NamespaceListParamsShape = array{
 *   cursor?: string|null, limit?: int|null
 * }
 */
final class NamespaceListParams implements BaseModel
{
    /** @use SdkModel<NamespaceListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * the next_cursor of a previous page; absent for the first page.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * page size, an integer from 1 to 200; the default is 50.
     */
    #[Optional]
    public ?int $limit;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $cursor = null, ?int $limit = null): self
    {
        $self = new self;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $limit && $self['limit'] = $limit;

        return $self;
    }

    /**
     * the next_cursor of a previous page; absent for the first page.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * page size, an integer from 1 to 200; the default is 50.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }
}
