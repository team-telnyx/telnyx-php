<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations\CommunitySttEngine;

/**
 * `pending`: submitted, awaiting an admin decision. `approved`: currently approved for its last-submitted configuration. `rejected`: the last submission was declined; see `review_notes`. `null`: never submitted, or a since-approved engine had a review-sensitive field change and needs re-approval.
 */
enum ReviewStatus: string
{
    case PENDING = 'pending';

    case APPROVED = 'approved';

    case REJECTED = 'rejected';
}
