<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data;

use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Series\GPU;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One minute of usage.
 *
 * @phpstan-import-type GPUShape from \Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Series\GPU
 *
 * @phpstan-type SeriesShape = array{
 *   cpuCoresAvg: float|null,
 *   cpuCoresMax: float|null,
 *   diskBytes: int|null,
 *   gpus: list<GPU|GPUShape>|null,
 *   memBytesAvg: int|null,
 *   memBytesMax: int|null,
 *   netRxBytes: int|null,
 *   netTxBytes: int|null,
 *   ts: \DateTimeInterface,
 * }
 */
final class Series implements BaseModel
{
    /** @use SdkModel<SeriesShape> */
    use SdkModel;

    /**
     * Host-measured (trusted). Average over the minute, in cores: CPU used by the whole sandbox VM, its virtualization overhead included, so a busy sandbox can read above its `cpu`, by up to 1 core. `null` when not reported for this period.
     */
    #[Required('cpu_cores_avg')]
    public ?float $cpuCoresAvg;

    /**
     * Host-measured (trusted). Peak in the minute: the busiest interval between two samples (about 15 s), in cores: CPU used by the whole sandbox VM, its virtualization overhead included, so a busy sandbox can read above its `cpu`, by up to 1 core. `null` when not reported for this period.
     */
    #[Required('cpu_cores_max')]
    public ?float $cpuCoresMax;

    /**
     * Bytes used on `/data` at the minute's last measurement. `null` when not measured in that minute.
     */
    #[Required('disk_bytes')]
    public ?int $diskBytes;

    /**
     * One entry per GPU, ordered by `index`; `null` when not reported for this period (for example, sandboxes started before GPU metrics, or images without glibc).
     *
     * @var list<GPU>|null $gpus
     */
    #[Required(list: GPU::class)]
    public ?array $gpus;

    /**
     * Guest-reported, display only. Memory used inside the sandbox: its processes, page cache in active use, and what it keeps in memory, such as files in `/dev/shm` and the kept output of its execs. Not the sandbox VM's total. Average of the minute's samples (about every 15 s), bytes. `null` when not reported for this period.
     */
    #[Required('mem_bytes_avg')]
    public ?int $memBytesAvg;

    /**
     * Guest-reported, display only. Memory used inside the sandbox: its processes, page cache in active use, and what it keeps in memory, such as files in `/dev/shm` and the kept output of its execs. Not the sandbox VM's total. Highest of the minute's samples, bytes. `null` when not reported for this period.
     */
    #[Required('mem_bytes_max')]
    public ?int $memBytesMax;

    /**
     * Host-measured (trusted). Bytes received by the sandbox in the minute. After a gap in measurement, the gap's bytes are in the first minute measured after it. `null` when not reported.
     */
    #[Required('net_rx_bytes')]
    public ?int $netRxBytes;

    /**
     * Host-measured (trusted). Bytes sent from the sandbox in the minute. After a gap in measurement, the gap's bytes are in the first minute measured after it. `null` when not reported.
     */
    #[Required('net_tx_bytes')]
    public ?int $netTxBytes;

    /**
     * Start of the minute.
     */
    #[Required]
    public \DateTimeInterface $ts;

    /**
     * `new Series()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Series::with(
     *   cpuCoresAvg: ...,
     *   cpuCoresMax: ...,
     *   diskBytes: ...,
     *   gpus: ...,
     *   memBytesAvg: ...,
     *   memBytesMax: ...,
     *   netRxBytes: ...,
     *   netTxBytes: ...,
     *   ts: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Series)
     *   ->withCPUCoresAvg(...)
     *   ->withCPUCoresMax(...)
     *   ->withDiskBytes(...)
     *   ->withGPUs(...)
     *   ->withMemBytesAvg(...)
     *   ->withMemBytesMax(...)
     *   ->withNetRxBytes(...)
     *   ->withNetTxBytes(...)
     *   ->withTs(...)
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
     * @param list<GPU|GPUShape>|null $gpus
     */
    public static function with(
        ?float $cpuCoresAvg,
        ?float $cpuCoresMax,
        ?int $diskBytes,
        ?array $gpus,
        ?int $memBytesAvg,
        ?int $memBytesMax,
        ?int $netRxBytes,
        ?int $netTxBytes,
        \DateTimeInterface $ts,
    ): self {
        $self = new self;

        $self['cpuCoresAvg'] = $cpuCoresAvg;
        $self['cpuCoresMax'] = $cpuCoresMax;
        $self['diskBytes'] = $diskBytes;
        $self['gpus'] = $gpus;
        $self['memBytesAvg'] = $memBytesAvg;
        $self['memBytesMax'] = $memBytesMax;
        $self['netRxBytes'] = $netRxBytes;
        $self['netTxBytes'] = $netTxBytes;
        $self['ts'] = $ts;

        return $self;
    }

    /**
     * Host-measured (trusted). Average over the minute, in cores: CPU used by the whole sandbox VM, its virtualization overhead included, so a busy sandbox can read above its `cpu`, by up to 1 core. `null` when not reported for this period.
     */
    public function withCPUCoresAvg(?float $cpuCoresAvg): self
    {
        $self = clone $this;
        $self['cpuCoresAvg'] = $cpuCoresAvg;

        return $self;
    }

    /**
     * Host-measured (trusted). Peak in the minute: the busiest interval between two samples (about 15 s), in cores: CPU used by the whole sandbox VM, its virtualization overhead included, so a busy sandbox can read above its `cpu`, by up to 1 core. `null` when not reported for this period.
     */
    public function withCPUCoresMax(?float $cpuCoresMax): self
    {
        $self = clone $this;
        $self['cpuCoresMax'] = $cpuCoresMax;

        return $self;
    }

    /**
     * Bytes used on `/data` at the minute's last measurement. `null` when not measured in that minute.
     */
    public function withDiskBytes(?int $diskBytes): self
    {
        $self = clone $this;
        $self['diskBytes'] = $diskBytes;

        return $self;
    }

    /**
     * One entry per GPU, ordered by `index`; `null` when not reported for this period (for example, sandboxes started before GPU metrics, or images without glibc).
     *
     * @param list<GPU|GPUShape>|null $gpus
     */
    public function withGPUs(?array $gpus): self
    {
        $self = clone $this;
        $self['gpus'] = $gpus;

        return $self;
    }

    /**
     * Guest-reported, display only. Memory used inside the sandbox: its processes, page cache in active use, and what it keeps in memory, such as files in `/dev/shm` and the kept output of its execs. Not the sandbox VM's total. Average of the minute's samples (about every 15 s), bytes. `null` when not reported for this period.
     */
    public function withMemBytesAvg(?int $memBytesAvg): self
    {
        $self = clone $this;
        $self['memBytesAvg'] = $memBytesAvg;

        return $self;
    }

    /**
     * Guest-reported, display only. Memory used inside the sandbox: its processes, page cache in active use, and what it keeps in memory, such as files in `/dev/shm` and the kept output of its execs. Not the sandbox VM's total. Highest of the minute's samples, bytes. `null` when not reported for this period.
     */
    public function withMemBytesMax(?int $memBytesMax): self
    {
        $self = clone $this;
        $self['memBytesMax'] = $memBytesMax;

        return $self;
    }

    /**
     * Host-measured (trusted). Bytes received by the sandbox in the minute. After a gap in measurement, the gap's bytes are in the first minute measured after it. `null` when not reported.
     */
    public function withNetRxBytes(?int $netRxBytes): self
    {
        $self = clone $this;
        $self['netRxBytes'] = $netRxBytes;

        return $self;
    }

    /**
     * Host-measured (trusted). Bytes sent from the sandbox in the minute. After a gap in measurement, the gap's bytes are in the first minute measured after it. `null` when not reported.
     */
    public function withNetTxBytes(?int $netTxBytes): self
    {
        $self = clone $this;
        $self['netTxBytes'] = $netTxBytes;

        return $self;
    }

    /**
     * Start of the minute.
     */
    public function withTs(\DateTimeInterface $ts): self
    {
        $self = clone $this;
        $self['ts'] = $ts;

        return $self;
    }
}
