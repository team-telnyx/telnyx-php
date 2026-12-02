<?php

declare(strict_types=1);

namespace Telnyx\TexmlApplications\TexmlApplicationListParams\Filter;

use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;
use Telnyx\TexmlApplications\TexmlApplicationListParams\Filter\FriendlyName\Operators;

/**
 * If present, applications with <code>friendly_name</code> exactly matching the given value will be returned. Matching is case-sensitive.
 *
 * @phpstan-import-type OperatorsShape from \Telnyx\TexmlApplications\TexmlApplicationListParams\Filter\FriendlyName\Operators
 *
 * @phpstan-type FriendlyNameVariants = string|Operators
 * @phpstan-type FriendlyNameShape = FriendlyNameVariants|OperatorsShape
 */
final class FriendlyName implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['string', Operators::class];
    }
}
