<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\ReadinessProbe;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-type TcpPortProbeShape = array{tcpPort: int, exec?: null|null}
 */
final class TcpPortProbe implements BaseModel
{
    /** @use SdkModel<TcpPortProbeShape> */
    use SdkModel;

    /**
     * Ready once this port accepts connections inside the sandbox.
     */
    #[Required('tcp_port')]
    public int $tcpPort;

    /**
     * Not set for a TCP port probe.
     *
     * @var null|null $exec
     */
    #[Optional(nullable: true)]
    public null $exec;

    /**
     * `new TcpPortProbe()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TcpPortProbe::with(tcpPort: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TcpPortProbe)->withTcpPort(...)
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
        int $tcpPort,
        ?Omitted $exec = Omitted::VALUE
    ): self {
        $self = new self;

        $self['tcpPort'] = $tcpPort;

        Omitted::VALUE !== $exec && $self['exec'] = $exec;

        return $self;
    }

    /**
     * Ready once this port accepts connections inside the sandbox.
     */
    public function withTcpPort(int $tcpPort): self
    {
        $self = clone $this;
        $self['tcpPort'] = $tcpPort;

        return $self;
    }

    /**
     * Not set for a TCP port probe.
     *
     * @param null|null $exec
     */
    public function withExec(null $exec): self
    {
        $self = clone $this;
        $self['exec'] = $exec;

        return $self;
    }
}
