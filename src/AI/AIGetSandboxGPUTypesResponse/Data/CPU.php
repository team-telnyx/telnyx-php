<?php

declare(strict_types=1);

namespace Telnyx\AI\AIGetSandboxGPUTypesResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * CPU cores per GPU: a sandbox of this type gets `default` × its GPU count.
 *
 * @phpstan-type CPUShape = array{default: float, max: float}
 */
final class CPU implements BaseModel
{
    /** @use SdkModel<CPUShape> */
    use SdkModel;

    /**
     * Per GPU: what a sandbox of this type gets, multiplied by its GPU count.
     */
    #[Required]
    public float $default;

    /**
     * Equal to `default`.
     */
    #[Required]
    public float $max;

    /**
     * `new CPU()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CPU::with(default: ..., max: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CPU)->withDefault(...)->withMax(...)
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
    public static function with(float $default, float $max): self
    {
        $self = new self;

        $self['default'] = $default;
        $self['max'] = $max;

        return $self;
    }

    /**
     * Per GPU: what a sandbox of this type gets, multiplied by its GPU count.
     */
    public function withDefault(float $default): self
    {
        $self = clone $this;
        $self['default'] = $default;

        return $self;
    }

    /**
     * Equal to `default`.
     */
    public function withMax(float $max): self
    {
        $self = clone $this;
        $self['max'] = $max;

        return $self;
    }
}
