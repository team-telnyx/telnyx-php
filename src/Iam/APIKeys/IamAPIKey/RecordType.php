<?php

declare(strict_types=1);

namespace Telnyx\Iam\APIKeys\IamAPIKey;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case API_KEY = 'api_key';
}
