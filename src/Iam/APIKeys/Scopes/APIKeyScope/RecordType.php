<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\Scopes\APIKeyScope;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case API_KEY_SCOPE = 'api_key_scope';
}
