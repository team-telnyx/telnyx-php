<?php

declare(strict_types=1);

namespace Telnyx\BrowserSessions\Actions\ActionCreateParams;

use Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\DomStable;
use Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\Ref;
use Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\Text;
use Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\URLPattern;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type URLPatternShape from \Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\URLPattern
 * @phpstan-import-type RefShape from \Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\Ref
 * @phpstan-import-type TextShape from \Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\Text
 * @phpstan-import-type DomStableShape from \Telnyx\BrowserSessions\Actions\ActionCreateParams\Condition\DomStable
 *
 * @phpstan-type ConditionVariants = URLPattern|Ref|Text|DomStable
 * @phpstan-type ConditionShape = ConditionVariants|URLPatternShape|RefShape|TextShape|DomStableShape
 */
final class Condition implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [URLPattern::class, Ref::class, Text::class, DomStable::class];
    }
}
