<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamGetAccessLogsResponse\Metadata;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type CursorsShape = array{after: string|null}
 */
final class Cursors implements BaseModel
{
    /** @use SdkModel<CursorsShape> */
    use SdkModel;

    /**
     * Pass it as `page[after]` to get the next page. `null` when the page holds fewer entries than `page[size]`.
     */
    #[Required]
    public ?string $after;

    /**
     * `new Cursors()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Cursors::with(after: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Cursors)->withAfter(...)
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
    public static function with(?string $after): self
    {
        $self = new self;

        $self['after'] = $after;

        return $self;
    }

    /**
     * Pass it as `page[after]` to get the next page. `null` when the page holds fewer entries than `page[size]`.
     */
    public function withAfter(?string $after): self
    {
        $self = clone $this;
        $self['after'] = $after;

        return $self;
    }
}
