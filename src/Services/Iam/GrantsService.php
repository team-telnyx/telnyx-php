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
     * Gives one of the organization's roles to a user or a service account of the organization. A grant cannot name the organization owner, who holds no roles. A principal holds at most 10 grants, and a role it already holds cannot be granted again. Once the organization has enabled IAM, the granted roles decide what the principal may do. A change applies to new requests within five seconds.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_grants.create`. Other users and service account tokens get `403`.
     *
     * @param string $principalID The ID of a user of the organization other than the owner, as the Organization Users API returns it, or the ID of a service account of the organization. Send it in lower case, as the API returns it.
     * @param PrincipalType|value-of<PrincipalType> $principalType whether the principal is a user or a service account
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
     * Only the organization owner can call this endpoint. Its action is `iam_grants.read`. Other users and service account tokens get `403`.
     *
     * @param string $filterPrincipalID keeps the grants to this user or service account
     * @param FilterPrincipalType|value-of<FilterPrincipalType> $filterPrincipalType keeps the grants to users or to service accounts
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
     * Only the organization owner can call this endpoint. Its action is `iam_grants.delete`. Other users and service account tokens get `403`.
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
