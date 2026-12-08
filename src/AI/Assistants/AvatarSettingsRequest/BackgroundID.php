<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\AvatarSettingsRequest;

/**
 * Preset background scene to render behind the avatar. Set either `background_id` or `background_color`, never both: use this field for a preset scene, or `background_color` for a solid color. Required when `background_color` is omitted or null. Omit this field or set it to null when `background_color` is set.
 */
enum BackgroundID: string
{
    case OFFICE = 'office';

    case STUDIO = 'studio';

    case RECEPTION = 'reception';

    case ILLUSTRATED_WORKSPACE = 'illustrated_workspace';
}
