<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetLogsResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Pagination metadata for log reads, which page by cursor. A growing log can't be numbered or counted stably, so there's no `page_number`, `total_pages` or `total_results`.
 *
 * @phpstan-type MetaShape = array{nextPageAfter: string|null, pageSize: int}
 */
final class Meta implements BaseModel
{
    /** @use SdkModel<MetaShape> */
    use SdkModel;

    /**
     * Value to pass as `page[after]` to get the next page. `null` means you have reached the end of the output available so far.
     */
    #[Required('next_page_after')]
    public ?string $nextPageAfter;

    /**
     * Records per page.
     */
    #[Required('page_size')]
    public int $pageSize;

    /**
     * `new Meta()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Meta::with(nextPageAfter: ..., pageSize: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Meta)->withNextPageAfter(...)->withPageSize(...)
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
     */
    public static function with(?string $nextPageAfter, int $pageSize): self
    {
        $self = new self;

        $self['nextPageAfter'] = $nextPageAfter;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Value to pass as `page[after]` to get the next page. `null` means you have reached the end of the output available so far.
     */
    public function withNextPageAfter(?string $nextPageAfter): self
    {
        $self = clone $this;
        $self['nextPageAfter'] = $nextPageAfter;

        return $self;
    }

    /**
     * Records per page.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }
}
