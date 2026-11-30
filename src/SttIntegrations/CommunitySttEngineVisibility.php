<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

/**
 * `private`: listed only for the owning organization, and usable only by it while `status` is `draft` or `active`. `public`: once `status` is `active`, listed for every organization via `GET /stt_integrations/discoverable` and usable by any organization, by the engine's `name`. A public engine that is not `active` (`draft`, `disabled` or `suspended`) is not usable by other organizations.
 */
enum CommunitySttEngineVisibility: string
{
    case PRIVATE = 'private';

    case PUBLIC = 'public';
}
