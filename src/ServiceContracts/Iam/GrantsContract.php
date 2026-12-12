<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Grants\GrantCreateParams\PrincipalType;
use Telnyx\Iam\Grants\GrantListParams\FilterPrincipalType;
use Telnyx\Iam\Grants\IamGrant;
use Telnyx\Iam\Grants\IamGrantResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface GrantsContract
{
    /**
     * @api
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
    ): IamGrantResponse;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id the grant's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamGrantResponse;
}
