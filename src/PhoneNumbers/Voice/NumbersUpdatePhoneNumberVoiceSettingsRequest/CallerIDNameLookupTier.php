<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\Voice\NumbersUpdatePhoneNumberVoiceSettingsRequest;

/**
 * The inbound caller name lookup tier. The initial tier is `standard`. This setting applies when `caller_id_name_enabled` is true. Omit this field to keep the saved tier.
 */
enum CallerIDNameLookupTier: string
{
    case STANDARD = 'standard';

    case ENHANCED = 'enhanced';
}
