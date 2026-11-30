<?php

declare(strict_types=1);

namespace Telnyx\AI;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A whole-number resource per GPU.
 *
 * @phpstan-type IntRangeShape = array{default: int, max: int}
 */
final class IntRange implements BaseModel
{
    /** @use SdkModel<IntRangeShape> */
    use SdkModel;

    /**
     * Per GPU: what a sandbox of this type gets, multiplied by its GPU count.
     */
    #[Required]
    public int $default;

    /**
     * Equal to `default`.
     */
    #[Required]
    public int $max;

    /**
     * `new IntRange()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IntRange::with(default: ..., max: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IntRange)->withDefault(...)->withMax(...)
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
    public static function with(int $default, int $max): self
    {
        $self = new self;

        $self['default'] = $default;
        $self['max'] = $max;

        return $self;
    }

    /**
     * Per GPU: what a sandbox of this type gets, multiplied by its GPU count.
     */
    public function withDefault(int $default): self
    {
        $self = clone $this;
        $self['default'] = $default;

        return $self;
    }

    /**
     * Equal to `default`.
     */
    public function withMax(int $max): self
    {
        $self = clone $this;
        $self['max'] = $max;

        return $self;
    }
}
