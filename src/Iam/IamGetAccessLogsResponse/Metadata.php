<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamGetAccessLogsResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamGetAccessLogsResponse\Metadata\Cursors;

/**
 * @phpstan-import-type CursorsShape from \Telnyx\Iam\IamGetAccessLogsResponse\Metadata\Cursors
 *
 * @phpstan-type MetadataShape = array{cursors: Cursors|CursorsShape}
 */
final class Metadata implements BaseModel
{
    /** @use SdkModel<MetadataShape> */
    use SdkModel;

    #[Required]
    public Cursors $cursors;

    /**
     * `new Metadata()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Metadata::with(cursors: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Metadata)->withCursors(...)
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
     * @param Cursors|CursorsShape $cursors
     */
    public static function with(Cursors|array $cursors): self
    {
        $self = new self;

        $self['cursors'] = $cursors;

        return $self;
    }

    /**
     * @param Cursors|CursorsShape $cursors
     */
    public function withCursors(Cursors|array $cursors): self
    {
        $self = clone $this;
        $self['cursors'] = $cursors;

        return $self;
    }
}
