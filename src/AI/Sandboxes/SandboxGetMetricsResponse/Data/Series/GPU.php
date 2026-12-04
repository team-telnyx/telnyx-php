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
 *   index: int,
 *   memBytes: int|null,
 *   memBytesMax: int|null,
 *   utilAvg: float|null,
 *   utilMax: float|null,
 * }
 */
final class GPU implements BaseModel
{
    /** @use SdkModel<GPUShape> */
    use SdkModel;

    /**
     * The GPU's number as `nvidia-smi` shows it inside the sandbox.
     */
    #[Required]
    public int $index;

    /**
     * Guest-reported, display only. GPU memory in use, as `nvidia-smi` reports it (the driver's own allocations included), measured in MiB. Average of the minute's readings, bytes. `null` when not reported for this period.
     */
    #[Required('mem_bytes')]
    public ?int $memBytes;

    /**
     * Guest-reported, display only. GPU memory in use, as `nvidia-smi` reports it (the driver's own allocations included), measured in MiB. Highest of the minute's readings, bytes. `null` when not reported for this period.
     */
    #[Required('mem_bytes_max')]
    public ?int $memBytesMax;

    /**
     * Guest-reported, display only. Share of time a kernel was running on the GPU, percent, averaged over the GPU driver's recent samples before each reading; not how many of the GPU's cores were busy. Average of the minute's readings (about every 15 s), percent. `null` when not reported for this period.
     */
    #[Required('util_avg')]
    public ?float $utilAvg;

    /**
     * Guest-reported, display only. Share of time a kernel was running on the GPU, percent, averaged over the GPU driver's recent samples before each reading; not how many of the GPU's cores were busy. The minute's busiest reading, percent. `null` when not reported for this period.
     */
    #[Required('util_max')]
    public ?float $utilMax;

    /**
     * `new GPU()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GPU::with(
     *   index: ..., memBytes: ..., memBytesMax: ..., utilAvg: ..., utilMax: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GPU)
     *   ->withIndex(...)
     *   ->withMemBytes(...)
     *   ->withMemBytesMax(...)
     *   ->withUtilAvg(...)
     *   ->withUtilMax(...)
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
        ?int $memBytesMax,
        ?float $utilAvg,
        ?float $utilMax,
    ): self {
        $self = new self;

        $self['index'] = $index;
        $self['memBytes'] = $memBytes;
        $self['memBytesMax'] = $memBytesMax;
        $self['utilAvg'] = $utilAvg;
        $self['utilMax'] = $utilMax;

        return $self;
    }

    /**
     * The GPU's number as `nvidia-smi` shows it inside the sandbox.
     */
    public function withIndex(int $index): self
    {
        $self = clone $this;
        $self['index'] = $index;

        return $self;
    }

    /**
     * Guest-reported, display only. GPU memory in use, as `nvidia-smi` reports it (the driver's own allocations included), measured in MiB. Average of the minute's readings, bytes. `null` when not reported for this period.
     */
    public function withMemBytes(?int $memBytes): self
    {
        $self = clone $this;
        $self['memBytes'] = $memBytes;

        return $self;
    }

    /**
     * Guest-reported, display only. GPU memory in use, as `nvidia-smi` reports it (the driver's own allocations included), measured in MiB. Highest of the minute's readings, bytes. `null` when not reported for this period.
     */
    public function withMemBytesMax(?int $memBytesMax): self
    {
        $self = clone $this;
        $self['memBytesMax'] = $memBytesMax;

        return $self;
    }

    /**
     * Guest-reported, display only. Share of time a kernel was running on the GPU, percent, averaged over the GPU driver's recent samples before each reading; not how many of the GPU's cores were busy. Average of the minute's readings (about every 15 s), percent. `null` when not reported for this period.
     */
    public function withUtilAvg(?float $utilAvg): self
    {
        $self = clone $this;
        $self['utilAvg'] = $utilAvg;

        return $self;
    }

    /**
     * Guest-reported, display only. Share of time a kernel was running on the GPU, percent, averaged over the GPU driver's recent samples before each reading; not how many of the GPU's cores were busy. The minute's busiest reading, percent. `null` when not reported for this period.
     */
    public function withUtilMax(?float $utilMax): self
    {
        $self = clone $this;
        $self['utilMax'] = $utilMax;

        return $self;
    }
}
