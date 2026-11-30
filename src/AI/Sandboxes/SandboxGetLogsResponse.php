<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Meta;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A page of stored output, in order. Paged by cursor: pass
 * `meta.next_page_after` as `page[after]` for the next page.
 *
 * @phpstan-import-type DataVariants from \Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data
 * @phpstan-import-type DataShape from \Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data
 * @phpstan-import-type MetaShape from \Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Meta
 *
 * @phpstan-type SandboxGetLogsResponseShape = array{
 *   data: list<DataShape>, meta: Meta|MetaShape
 * }
 */
final class SandboxGetLogsResponse implements BaseModel
{
    /** @use SdkModel<SandboxGetLogsResponseShape> */
    use SdkModel;

    /** @var list<DataVariants> $data */
    #[Required(list: Data::class)]
    public array $data;

    /**
     * Pagination metadata for log reads, which page by cursor. A growing log can't be numbered or counted stably, so there's no `page_number`, `total_pages` or `total_results`.
     */
    #[Required]
    public Meta $meta;

    /**
     * `new SandboxGetLogsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SandboxGetLogsResponse::with(data: ..., meta: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SandboxGetLogsResponse)->withData(...)->withMeta(...)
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
     * @param list<DataShape> $data
     * @param Meta|MetaShape $meta
     */
    public static function with(array $data, Meta|array $meta): self
    {
        $self = new self;

        $self['data'] = $data;
        $self['meta'] = $meta;

        return $self;
    }

    /**
     * @param list<DataShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * Pagination metadata for log reads, which page by cursor. A growing log can't be numbered or counted stably, so there's no `page_number`, `total_pages` or `total_results`.
     *
     * @param Meta|MetaShape $meta
     */
    public function withMeta(Meta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
