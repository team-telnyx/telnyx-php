<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\Step1;

enum Step: string
{
    case SEED_GUARDRAIL = 'seed_guardrail';

    case DENY_API_KEY_AUTHENTICATION = 'deny_api_key_authentication';

    case DENY_API_KEY_CREATION = 'deny_api_key_creation';

    case SET_SAT_LIFETIME = 'set_sat_lifetime';
}
