<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\Iam\Settings\IamSettingsResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\SettingsContract;

/**
 * Whether the organization has enabled IAM.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class SettingsService implements SettingsContract
{
    /**
     * @api
     */
    public SettingsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SettingsRawService($client);
    }

    /**
     * @api
     *
     * Returns whether the organization has enabled IAM. An organization starts with IAM disabled, and `updated_at` is `null` until its settings are first changed.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_settings.read`. Other users and service account tokens get `403`.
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
     * Enables or disables IAM for the organization.
     *
     * Once IAM is enabled, the roles granted to each user and service account decide what it may do, and a user or a service account without a grant is refused every action. A user signed in with a session or an OAuth token always keeps seven actions that no role can remove: `account_levels.read`, `in_app_notification.read`, `organization.read`, `self.read`, `self.update`, `whoami.read`, and `workspace.read`. The organization owner holds no roles and is never refused for a missing grant. Once IAM is on, a scope on one of the owner's own API keys still narrows that key.
     *
     * While IAM is disabled, grants and API key scopes change nothing, and users and service accounts keep their existing permissions. Roles, grants, and scopes stay as they are, so IAM can be enabled again without rewriting them. A change applies to new requests within five seconds.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_settings.update`. Other users and service account tokens get `403`.
     *
     * @param bool $enabled `true` enables IAM for the organization, and `false` disables it
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function patchAll(
        ?bool $enabled = null,
        RequestOptions|array|null $requestOptions = null
    ): IamSettingsResponse {
        $params = array_filter(
            ['enabled' => $enabled ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->patchAll(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
