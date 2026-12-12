<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\IamServiceAccountTokenRules;
use Telnyx\Iam\Settings\IamSettingsResponse;
use Telnyx\Iam\Settings\IamV2APIKeyRules;
use Telnyx\Iam\Settings\SettingPatchAllParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\SettingsRawContract;

/**
 * Whether the organization has enabled IAM.
 *
 * @phpstan-import-type IamServiceAccountTokenRulesShape from \Telnyx\Iam\Settings\IamServiceAccountTokenRules
 * @phpstan-import-type IamV2APIKeyRulesShape from \Telnyx\Iam\Settings\IamV2APIKeyRules
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SettingsRawService implements SettingsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @return BaseResponse<IamSettingsResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/settings',
            options: $requestOptions,
            convert: IamSettingsResponse::class,
        );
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
     * @param array{
     *   enabled?: bool,
     *   serviceAccountTokenRules?: IamServiceAccountTokenRules|IamServiceAccountTokenRulesShape,
     *   v2APIKeyRules?: IamV2APIKeyRules|IamV2APIKeyRulesShape,
     * }|SettingPatchAllParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamSettingsResponse>
     *
     * @throws APIException
     */
    public function patchAll(
        array|SettingPatchAllParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SettingPatchAllParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: 'iam/settings',
            body: (object) $parsed,
            options: $options,
            convert: IamSettingsResponse::class,
        );
    }
}
