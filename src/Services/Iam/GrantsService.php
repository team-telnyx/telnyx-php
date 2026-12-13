<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Grants\GrantCreateParams\PrincipalType;
use Telnyx\Iam\Grants\GrantListParams\FilterPrincipalType;
use Telnyx\Iam\Grants\IamGrant;
use Telnyx\Iam\Grants\IamGrantResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\GrantsContract;

/**
 * Which users and service accounts hold which roles.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class GrantsService implements GrantsContract
{
    /**
     * @api
     */
    public GrantsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new GrantsRawService($client);
    }

    /**
     * @api
     *
     * Grants a role to a user, a service account, or a Mission Control organization group of the organization. A principal can hold at most 10 roles, and the organization owner cannot hold grants. Groups and their active members sync from Mission Control every five minutes, keeping their Mission Control UUIDs.
     *
     * Its action is `iam_grants.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $principalID the ID of the user, service account, or Mission Control organization group (UUID from `GET /v2/organizations/groups`), in lower case as the API returns it
     * @param PrincipalType|value-of<PrincipalType> $principalType whether the principal is a user, a service account, or a group
     * @param string $roleID the role to grant, one of the organization's roles
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $principalID,
        PrincipalType|string $principalType,
        string $roleID,
        RequestOptions|array|null $requestOptions = null,
    ): IamGrantResponse {
        $params = [
            'principalID' => $principalID,
            'principalType' => $principalType,
            'roleID' => $roleID,
        ];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the organization's grants, newest first. Filter by role to see who holds it, or by principal to see the roles a user or a service account holds.
     *
     * Its action is `iam_grants.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $filterPrincipalID keeps the grants to this user or service account
     * @param FilterPrincipalType|value-of<FilterPrincipalType> $filterPrincipalType keep grants for this principal type: `user`, `service_account`, or `group`
     * @param string $filterRoleID keeps the grants of this role
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamGrant>
     *
     * @throws APIException
     */
    public function list(
        ?string $filterPrincipalID = null,
        FilterPrincipalType|string|null $filterPrincipalType = null,
        ?string $filterRoleID = null,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterPrincipalID' => $filterPrincipalID ?? Omitted::VALUE,
                'filterPrincipalType' => $filterPrincipalType ?? Omitted::VALUE,
                'filterRoleID' => $filterRoleID ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Revokes a grant, so the principal no longer holds the role. While IAM is enabled, a user or a service account left without grants is refused every action, apart from the seven actions a user signed in with a session or an OAuth token always keeps: `account_levels.read`, `in_app_notification.read`, `organization.read`, `self.read`, `self.update`, `whoami.read`, and `workspace.read`. A change applies to new requests within five seconds.
     *
     * Its action is `iam_grants.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the grant's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamGrantResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
