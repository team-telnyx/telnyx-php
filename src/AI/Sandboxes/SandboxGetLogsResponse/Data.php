<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\SandboxGetLogsResponse;

use Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data\LogGap;
use Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data\LogLine;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * One line of the sandbox's output.
 *
 * @phpstan-import-type LogLineShape from \Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data\LogLine
 * @phpstan-import-type LogGapShape from \Telnyx\AI\Sandboxes\SandboxGetLogsResponse\Data\LogGap
 *
 * @phpstan-type DataVariants = LogLine|LogGap
 * @phpstan-type DataShape = DataVariants|LogLineShape|LogGapShape
 */
final class Data implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['line' => LogLine::class, 'gap' => LogGap::class];
    }
}
