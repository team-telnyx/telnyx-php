<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\Iam\Settings\IamServiceAccountTokenRules;
use Telnyx\Iam\Settings\IamSettingsResponse;
use Telnyx\Iam\Settings\IamV2APIKeyRules;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\SettingsContract;
use Telnyx\Services\Iam\Settings\ActionsService;

/**
 * Whether the organization has enabled IAM.
 *
 * @phpstan-import-type IamServiceAccountTokenRulesShape from \Telnyx\Iam\Settings\IamServiceAccountTokenRules
 * @phpstan-import-type IamV2APIKeyRulesShape from \Telnyx\Iam\Settings\IamV2APIKeyRules
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SettingsService implements SettingsContract
{
    /**
     * @api
     */
    public SettingsRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SettingsRawService($client);
        $this->actions = new ActionsService($client);
    }

    /**
     * @api
     *
     * Returns IAM enablement and the organization's API-key and service account token rules. An organization starts with IAM disabled, and `updated_at` is `null` until its settings are first changed.
     *
     * Rules apply when IAM is enabled and enforcement is active. API-key lifetime caps apply on creation and user updates; service account token lifetime caps apply on creation only. Existing credentials are not rewritten.
     *
     * Its action is `iam_settings.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): IamSettingsResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates IAM enablement and the organization's API-key and service account token rules.
     *
     * Once IAM is enabled, the roles granted to each user, group, and service account decide what it may do, and a user or a service account without a grant is refused every action. A user signed in with a session or an OAuth token always keeps seven actions that no role can remove: `account_levels.read`, `in_app_notification.read`, `organization.read`, `self.read`, `self.update`, `whoami.read`, and `workspace.read`. The organization owner holds no roles and is never refused for a missing grant. Once IAM is on, a scope on one of the owner's own API keys still narrows that key.
     *
     * While IAM is disabled, grants, API key scopes, and credential rules change nothing, and users and service accounts keep their existing permissions. Roles, grants, scopes, and rules stay as they are, so IAM can be enabled again without rewriting them. Omitted fields keep their current values; setting a lifetime cap to `null` clears it. Existing credentials are not rewritten. A change applies to new requests within five seconds.
     *
     * Its action is `iam_settings.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param bool $enabled `true` enables IAM for the organization, and `false` disables it
     * @param IamServiceAccountTokenRules|IamServiceAccountTokenRulesShape $serviceAccountTokenRules
     * @param IamV2APIKeyRules|IamV2APIKeyRulesShape $v2APIKeyRules
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function patchAll(
        ?bool $enabled = null,
        IamServiceAccountTokenRules|array|null $serviceAccountTokenRules = null,
        IamV2APIKeyRules|array|null $v2APIKeyRules = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamSettingsResponse {
        $params = array_filter(
            [
                'enabled' => $enabled ?? Omitted::VALUE,
                'serviceAccountTokenRules' => $serviceAccountTokenRules ?? Omitted::VALUE,
                'v2APIKeyRules' => $v2APIKeyRules ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->patchAll(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
