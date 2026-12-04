<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The latest values plus a per-minute series for a time range: CPU, memory, disk, network, and each GPU's utilization and memory. The range defaults to the last 60 minutes of the sandbox's life (up to now, or to its end) and spans at most 24 h; the series has one point per 60 s, is empty where nothing is stored, and is kept 30 days.
 *
 * CPU, network and disk are measured on the host, outside the sandbox; disk is the bytes used on `/data`, the sandbox's disk, refreshed every one to two minutes, and doesn't include the root filesystem. Memory and GPU numbers are reported from inside the sandbox. Memory, disk and GPU numbers are for display only. GPU numbers are read inside the sandbox with `nvidia-smi` about every 15 s, so they need an image with glibc. A sandbox's last few seconds, and a sandbox that lives less than about 15 s, may not be measured.
 *
 * @see Telnyx\Services\AI\SandboxesService::retrieveMetrics()
 *
 * @phpstan-type SandboxRetrieveMetricsParamsShape = array{
 *   from?: \DateTimeInterface|null, to?: \DateTimeInterface|null
 * }
 */
final class SandboxRetrieveMetricsParams implements BaseModel
{
    /** @use SdkModel<SandboxRetrieveMetricsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Start of the range (RFC 3339, with a UTC offset). Default: 60 minutes before `to`, clipped to the sandbox's lifetime.
     */
    #[Optional]
    public ?\DateTimeInterface $from;

    /**
     * End of the range (RFC 3339, with a UTC offset). Default: now, or the sandbox's end if it has ended.
     */
    #[Optional]
    public ?\DateTimeInterface $to;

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
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null
    ): self {
        $self = new self;

        null !== $from && $self['from'] = $from;
        null !== $to && $self['to'] = $to;

        return $self;
    }

    /**
     * Start of the range (RFC 3339, with a UTC offset). Default: 60 minutes before `to`, clipped to the sandbox's lifetime.
     */
    public function withFrom(\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * End of the range (RFC 3339, with a UTC offset). Default: now, or the sandbox's end if it has ended.
     */
    public function withTo(\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
