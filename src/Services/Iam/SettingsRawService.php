<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Iam\Settings\IamSettingsResponse;
use Telnyx\Iam\Settings\SettingPatchAllParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\SettingsRawContract;

/**
 * Whether the organization has enabled IAM.
 *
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
     * Returns whether the organization has enabled IAM. An organization starts with IAM disabled, and `updated_at` is `null` until its settings are first changed.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_settings.read`. Other users and service account tokens get `403`.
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
     * Enables or disables IAM for the organization.
     *
     * Once IAM is enabled, the roles granted to each user and service account decide what it may do, and a user or a service account without a grant is refused every action. A user signed in with a session or an OAuth token always keeps seven actions that no role can remove: `account_levels.read`, `in_app_notification.read`, `organization.read`, `self.read`, `self.update`, `whoami.read`, and `workspace.read`. The organization owner holds no roles and is never refused for a missing grant. Once IAM is on, a scope on one of the owner's own API keys still narrows that key.
     *
     * While IAM is disabled, grants and API key scopes change nothing, and users and service accounts keep their existing permissions. Roles, grants, and scopes stay as they are, so IAM can be enabled again without rewriting them. A change applies to new requests within five seconds.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_settings.update`. Other users and service account tokens get `403`.
     *
     * @param array{enabled?: bool}|SettingPatchAllParams $params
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
