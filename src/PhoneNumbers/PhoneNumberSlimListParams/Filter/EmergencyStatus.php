<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter;

use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;
use Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter\EmergencyStatus\EmergencyStatusValue;
use Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter\EmergencyStatus\Operators;

/**
 * Filter by emergency status using a scalar value (filter[emergency_status]) or nested equality (filter[emergency_status][eq]).
 *
 * @phpstan-import-type OperatorsShape from \Telnyx\PhoneNumbers\PhoneNumberSlimListParams\Filter\EmergencyStatus\Operators
 *
 * @phpstan-type EmergencyStatusVariants = Operators|value-of<EmergencyStatusValue>
 * @phpstan-type EmergencyStatusShape = EmergencyStatusVariants|OperatorsShape
 */
final class EmergencyStatus implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [EmergencyStatusValue::class, Operators::class];
    }
}
