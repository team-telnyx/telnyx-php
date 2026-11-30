<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Enables or disables IAM for the organization.
 *
 * Once IAM is enabled, the roles granted to each user and service account decide what it may do, and a user or a service account without a grant is refused every action. A user signed in with a session or an OAuth token always keeps seven actions that no role can remove: `account_levels.read`, `in_app_notification.read`, `organization.read`, `self.read`, `self.update`, `whoami.read`, and `workspace.read`. The organization owner holds no roles and is never refused for a missing grant. Once IAM is on, a scope on one of the owner's own API keys still narrows that key.
 *
 * While IAM is disabled, grants and API key scopes change nothing, and users and service accounts keep their existing permissions. Roles, grants, and scopes stay as they are, so IAM can be enabled again without rewriting them. A change applies to new requests within five seconds.
 *
 * Only the organization owner can call this endpoint. Its action is `iam_settings.update`. Other users and service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\SettingsService::patchAll()
 *
 * @phpstan-type SettingPatchAllParamsShape = array{enabled?: bool|null}
 */
final class SettingPatchAllParams implements BaseModel
{
    /** @use SdkModel<SettingPatchAllParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * `true` enables IAM for the organization, and `false` disables it.
     */
    #[Optional]
    public ?bool $enabled;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?bool $enabled = null): self
    {
        $self = new self;

        null !== $enabled && $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * `true` enables IAM for the organization, and `false` disables it.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }
}
