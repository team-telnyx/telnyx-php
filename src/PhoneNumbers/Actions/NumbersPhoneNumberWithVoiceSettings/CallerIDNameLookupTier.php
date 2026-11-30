<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings;

/**
 * The inbound caller name lookup tier. The initial tier is `standard`. This setting applies when `caller_id_name_enabled` is true. The field may be omitted when tier selection is unavailable.
 */
enum CallerIDNameLookupTier: string
{
    case STANDARD = 'standard';

    case ENHANCED = 'enhanced';
}
