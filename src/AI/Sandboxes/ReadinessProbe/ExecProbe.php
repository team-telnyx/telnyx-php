<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\ReadinessProbe;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-type ExecProbeShape = array{exec: list<string>, tcpPort?: null|null}
 */
final class ExecProbe implements BaseModel
{
    /** @use SdkModel<ExecProbeShape> */
    use SdkModel;

    /**
     * Ready once this command (argv) exits with 0.
     *
     * @var list<string> $exec
     */
    #[Required(list: 'string')]
    public array $exec;

    /**
     * Not set for an exec probe.
     *
     * @var null|null $tcpPort
     */
    #[Optional('tcp_port', nullable: true)]
    public null $tcpPort;

    /**
     * `new ExecProbe()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ExecProbe::with(exec: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ExecProbe)->withExec(...)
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
     * @param list<string> $exec
     */
    public static function with(
        array $exec,
        ?Omitted $tcpPort = Omitted::VALUE
    ): self {
        $self = new self;

        $self['exec'] = $exec;

        Omitted::VALUE !== $tcpPort && $self['tcpPort'] = $tcpPort;

        return $self;
    }

    /**
     * Ready once this command (argv) exits with 0.
     *
     * @param list<string> $exec
     */
    public function withExec(array $exec): self
    {
        $self = clone $this;
        $self['exec'] = $exec;

        return $self;
    }

    /**
     * Not set for an exec probe.
     *
     * @param null|null $tcpPort
     */
    public function withTcpPort(null $tcpPort): self
    {
        $self = clone $this;
        $self['tcpPort'] = $tcpPort;

        return $self;
    }
}
