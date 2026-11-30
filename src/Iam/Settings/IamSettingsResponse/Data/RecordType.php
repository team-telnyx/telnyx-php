<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\IamSettingsResponse\Data;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_SETTINGS = 'iam_settings';
}
