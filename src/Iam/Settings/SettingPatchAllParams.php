<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Updates IAM enablement and the organization's API-key and service account token rules.
 *
 * Once IAM is enabled, the roles granted to each user, group, and service account decide what it may do, and a user or a service account without a grant is refused every action. A user signed in with a session or an OAuth token always keeps seven actions that no role can remove: `account_levels.read`, `in_app_notification.read`, `organization.read`, `self.read`, `self.update`, `whoami.read`, and `workspace.read`. The organization owner holds no roles and is never refused for a missing grant. Once IAM is on, a scope on one of the owner's own API keys still narrows that key.
 *
 * While IAM is disabled, grants, API key scopes, and credential rules change nothing, and users and service accounts keep their existing permissions. Roles, grants, scopes, and rules stay as they are, so IAM can be enabled again without rewriting them. Omitted fields keep their current values; setting a lifetime cap to `null` clears it. Existing credentials are not rewritten. A change applies to new requests within five seconds.
 *
 * Its action is `iam_settings.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\SettingsService::patchAll()
 *
 * @phpstan-import-type IamServiceAccountTokenRulesShape from \Telnyx\Iam\Settings\IamServiceAccountTokenRules
 * @phpstan-import-type IamV2APIKeyRulesShape from \Telnyx\Iam\Settings\IamV2APIKeyRules
 *
 * @phpstan-type SettingPatchAllParamsShape = array{
 *   enabled?: bool|null,
 *   serviceAccountTokenRules?: null|IamServiceAccountTokenRules|IamServiceAccountTokenRulesShape,
 *   v2APIKeyRules?: null|IamV2APIKeyRules|IamV2APIKeyRulesShape,
 * }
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

    #[Optional('service_account_token_rules')]
    public ?IamServiceAccountTokenRules $serviceAccountTokenRules;

    #[Optional('v2_api_key_rules')]
    public ?IamV2APIKeyRules $v2APIKeyRules;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param IamServiceAccountTokenRules|IamServiceAccountTokenRulesShape|null $serviceAccountTokenRules
     * @param IamV2APIKeyRules|IamV2APIKeyRulesShape|null $v2APIKeyRules
     */
    public static function with(
        ?bool $enabled = null,
        IamServiceAccountTokenRules|array|null $serviceAccountTokenRules = null,
        IamV2APIKeyRules|array|null $v2APIKeyRules = null,
    ): self {
        $self = new self;

        null !== $enabled && $self['enabled'] = $enabled;
        null !== $serviceAccountTokenRules && $self['serviceAccountTokenRules'] = $serviceAccountTokenRules;
        null !== $v2APIKeyRules && $self['v2APIKeyRules'] = $v2APIKeyRules;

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

    /**
     * @param IamServiceAccountTokenRules|IamServiceAccountTokenRulesShape $serviceAccountTokenRules
     */
    public function withServiceAccountTokenRules(
        IamServiceAccountTokenRules|array $serviceAccountTokenRules
    ): self {
        $self = clone $this;
        $self['serviceAccountTokenRules'] = $serviceAccountTokenRules;

        return $self;
    }

    /**
     * @param IamV2APIKeyRules|IamV2APIKeyRulesShape $v2APIKeyRules
     */
    public function withV2APIKeyRules(
        IamV2APIKeyRules|array $v2APIKeyRules
    ): self {
        $self = clone $this;
        $self['v2APIKeyRules'] = $v2APIKeyRules;

        return $self;
    }
}
