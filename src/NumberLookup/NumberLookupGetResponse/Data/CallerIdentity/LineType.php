<?php

declare(strict_types=1);

namespace Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity;

/**
 * The identity data source's view of the line type, at finer granularity than `portability.line_type`. May disagree with `portability.*`, which comes from LRN data. Null when not available.
 */
enum LineType: string
{
    case LANDLINE = 'landline';

    case MOBILE = 'mobile';

    case FIXED_VOIP = 'fixed_voip';

    case NON_FIXED_VOIP = 'non_fixed_voip';

    case PREMIUM = 'premium';

    case TOLL_FREE = 'toll_free';

    case VOICEMAIL = 'voicemail';

    case OTHER = 'other';
}
