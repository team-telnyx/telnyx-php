<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data;

use Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Latest\GPU;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The most recent sample (taken every 15 s).
 *
 * @phpstan-import-type GPUShape from \Telnyx\AI\Sandboxes\SandboxGetMetricsResponse\Data\Latest\GPU
 *
 * @phpstan-type LatestShape = array{
 *   cpuCores: float|null,
 *   diskBytes: int|null,
 *   gpus: list<GPU|GPUShape>|null,
 *   memBytes: int|null,
 *   netRxBytes: int|null,
 *   netTxBytes: int|null,
 *   ts: \DateTimeInterface,
 * }
 */
final class Latest implements BaseModel
{
    /** @use SdkModel<LatestShape> */
    use SdkModel;

    /**
     * Host-measured (trusted). Average since the previous sample (usually about 15 s earlier; for the first, since the sandbox started), in cores: CPU used by the whole sandbox VM, its virtualization overhead included, so a busy sandbox can read above its `cpu`, by up to 1 core. `null` when not reported for this period.
     */
    #[Required('cpu_cores')]
    public ?float $cpuCores;

    /**
     * Bytes used on `/data`, the sandbox's disk, measured outside the sandbox every one to two minutes; for display only. It doesn't include the root filesystem. `null` when not measured.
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
     * Guest-reported, display only. Memory used inside the sandbox: its processes, page cache in active use, and what it keeps in memory, such as files in `/dev/shm` and the kept output of its execs. Not the sandbox VM's total. Bytes, at the latest sample. `null` when not reported for this period.
     */
    #[Required('mem_bytes')]
    public ?int $memBytes;

    /**
     * Host-measured (trusted). Bytes received by the sandbox since the previous sample (usually about 15 s earlier; for the first, since the sandbox started). `null` when not reported.
     */
    #[Required('net_rx_bytes')]
    public ?int $netRxBytes;

    /**
     * Host-measured (trusted). Bytes sent from the sandbox since the previous sample (usually about 15 s earlier; for the first, since the sandbox started). `null` when not reported.
     */
    #[Required('net_tx_bytes')]
    public ?int $netTxBytes;

    /**
     * When the latest sample was taken. Each value in `latest` is from within a minute of it, except `disk_bytes`, which is refreshed every one to two minutes and shown for up to four, and `gpus`; both may be newer than `ts`.
     */
    #[Required]
    public \DateTimeInterface $ts;

    /**
     * `new Latest()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Latest::with(
     *   cpuCores: ...,
     *   diskBytes: ...,
     *   gpus: ...,
     *   memBytes: ...,
     *   netRxBytes: ...,
     *   netTxBytes: ...,
     *   ts: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Latest)
     *   ->withCPUCores(...)
     *   ->withDiskBytes(...)
     *   ->withGPUs(...)
     *   ->withMemBytes(...)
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
        ?float $cpuCores,
        ?int $diskBytes,
        ?array $gpus,
        ?int $memBytes,
        ?int $netRxBytes,
        ?int $netTxBytes,
        \DateTimeInterface $ts,
    ): self {
        $self = new self;

        $self['cpuCores'] = $cpuCores;
        $self['diskBytes'] = $diskBytes;
        $self['gpus'] = $gpus;
        $self['memBytes'] = $memBytes;
        $self['netRxBytes'] = $netRxBytes;
        $self['netTxBytes'] = $netTxBytes;
        $self['ts'] = $ts;

        return $self;
    }

    /**
     * Host-measured (trusted). Average since the previous sample (usually about 15 s earlier; for the first, since the sandbox started), in cores: CPU used by the whole sandbox VM, its virtualization overhead included, so a busy sandbox can read above its `cpu`, by up to 1 core. `null` when not reported for this period.
     */
    public function withCPUCores(?float $cpuCores): self
    {
        $self = clone $this;
        $self['cpuCores'] = $cpuCores;

        return $self;
    }

    /**
     * Bytes used on `/data`, the sandbox's disk, measured outside the sandbox every one to two minutes; for display only. It doesn't include the root filesystem. `null` when not measured.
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
     * Guest-reported, display only. Memory used inside the sandbox: its processes, page cache in active use, and what it keeps in memory, such as files in `/dev/shm` and the kept output of its execs. Not the sandbox VM's total. Bytes, at the latest sample. `null` when not reported for this period.
     */
    public function withMemBytes(?int $memBytes): self
    {
        $self = clone $this;
        $self['memBytes'] = $memBytes;

        return $self;
    }

    /**
     * Host-measured (trusted). Bytes received by the sandbox since the previous sample (usually about 15 s earlier; for the first, since the sandbox started). `null` when not reported.
     */
    public function withNetRxBytes(?int $netRxBytes): self
    {
        $self = clone $this;
        $self['netRxBytes'] = $netRxBytes;

        return $self;
    }

    /**
     * Host-measured (trusted). Bytes sent from the sandbox since the previous sample (usually about 15 s earlier; for the first, since the sandbox started). `null` when not reported.
     */
    public function withNetTxBytes(?int $netTxBytes): self
    {
        $self = clone $this;
        $self['netTxBytes'] = $netTxBytes;

        return $self;
    }

    /**
     * When the latest sample was taken. Each value in `latest` is from within a minute of it, except `disk_bytes`, which is refreshed every one to two minutes and shown for up to four, and `gpus`; both may be newer than `ts`.
     */
    public function withTs(\DateTimeInterface $ts): self
    {
        $self = clone $this;
        $self['ts'] = $ts;

        return $self;
    }
}
