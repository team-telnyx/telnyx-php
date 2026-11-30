<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Series;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One GPU in a per-minute sample.
 *
 * @phpstan-type GPUShape = array{
 *   index: int, memBytes: int|null, utilAvg: float|null, utilMax: float|null
 * }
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
     * Guest-reported, display only. Average utilization, percent. `null` when not reported for this period.
     */
    #[Required('util_avg')]
    public ?float $utilAvg;

    /**
     * Guest-reported, display only. Peak utilization, percent. `null` when not reported for this period.
     */
    #[Required('util_max')]
    public ?float $utilMax;

    /**
     * `new GPU()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GPU::with(index: ..., memBytes: ..., utilAvg: ..., utilMax: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GPU)->withIndex(...)->withMemBytes(...)->withUtilAvg(...)->withUtilMax(...)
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
    public static function with(
        int $index,
        ?int $memBytes,
        ?float $utilAvg,
        ?float $utilMax
    ): self {
        $self = new self;

        $self['index'] = $index;
        $self['memBytes'] = $memBytes;
        $self['utilAvg'] = $utilAvg;
        $self['utilMax'] = $utilMax;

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
     * Guest-reported, display only. Average utilization, percent. `null` when not reported for this period.
     */
    public function withUtilAvg(?float $utilAvg): self
    {
        $self = clone $this;
        $self['utilAvg'] = $utilAvg;

        return $self;
    }

    /**
     * Guest-reported, display only. Peak utilization, percent. `null` when not reported for this period.
     */
    public function withUtilMax(?float $utilMax): self
    {
        $self = clone $this;
        $self['utilMax'] = $utilMax;

        return $self;
    }
}
