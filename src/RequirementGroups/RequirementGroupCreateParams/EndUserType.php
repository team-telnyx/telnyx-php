<?php

declare(strict_types=1);

namespace Telnyx\RequirementGroups\RequirementGroupCreateParams;

/**
 * Who will hold the phone numbers ordered with this requirement group: a business (`company`) or a person (`individual`). Accepted for any country. Required where the regulatory requirements that apply differ for a company and for an individual, which is currently India (`IN`); omitting it there returns `422`. Optional elsewhere. This value is accepted on create, cannot be changed afterwards, and is not returned in the requirement group response.
 */
enum EndUserType: string
{
    case COMPANY = 'company';

    case INDIVIDUAL = 'individual';
}
