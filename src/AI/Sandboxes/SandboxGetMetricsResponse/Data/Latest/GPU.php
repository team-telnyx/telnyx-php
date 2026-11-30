<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Latest;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One GPU in the latest sample.
 *
 * @phpstan-type GPUShape = array{index: int, memBytes: int|null, util: float|null}
 */
final class GPU implements BaseModel
{
    /** @use SdkModel<GPUShape> */
    use SdkModel;

    /**
     * GPU index inside the sandbox.
     */
    #[Required]
    public int $index;

    /**
     * Guest-reported, display only. GPU memory used, bytes. `null` when not reported for this period.
     */
    #[Required('mem_bytes')]
    public ?int $memBytes;

    /**
     * Guest-reported, display only. Utilization, percent. `null` when not reported for this period.
     */
    #[Required]
    public ?float $util;

    /**
     * `new GPU()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GPU::with(index: ..., memBytes: ..., util: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GPU)->withIndex(...)->withMemBytes(...)->withUtil(...)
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
    public static function with(int $index, ?int $memBytes, ?float $util): self
    {
        $self = new self;

        $self['index'] = $index;
        $self['memBytes'] = $memBytes;
        $self['util'] = $util;

        return $self;
    }

    /**
     * GPU index inside the sandbox.
     */
    public function withIndex(int $index): self
    {
        $self = clone $this;
        $self['index'] = $index;

        return $self;
    }

    /**
     * Guest-reported, display only. GPU memory used, bytes. `null` when not reported for this period.
     */
    public function withMemBytes(?int $memBytes): self
    {
        $self = clone $this;
        $self['memBytes'] = $memBytes;

        return $self;
    }

    /**
     * Guest-reported, display only. Utilization, percent. `null` when not reported for this period.
     */
    public function withUtil(?float $util): self
    {
        $self = clone $this;
        $self['util'] = $util;

        return $self;
    }
}
