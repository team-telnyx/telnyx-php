<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\AI\Sandboxes\ReadinessProbe\ExecProbe;
use Telnyx\AI\Sandboxes\ReadinessProbe\TcpPortProbe;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * How to tell the sandbox is ready; drives the `ready` field. Set exactly one of `tcp_port` or `exec`; the other may be omitted or `null`.
 *
 * @phpstan-import-type TcpPortProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe\TcpPortProbe
 * @phpstan-import-type ExecProbeShape from \Telnyx\AI\Sandboxes\ReadinessProbe\ExecProbe
 *
 * @phpstan-type ReadinessProbeVariants = TcpPortProbe|ExecProbe
 * @phpstan-type ReadinessProbeShape = ReadinessProbeVariants|TcpPortProbeShape|ExecProbeShape
 */
final class ReadinessProbe implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [TcpPortProbe::class, ExecProbe::class];
    }
}
