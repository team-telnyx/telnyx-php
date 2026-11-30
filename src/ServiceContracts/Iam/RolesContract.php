<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\IamRole;
use Telnyx\Iam\Roles\IamRoleResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface RolesContract
{
    /**
     * @api
     *
     * @param string $name the role's name, unique in the organization without regard to case
     * @param string|Omitted|null $description what the role is for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        string|Omitted|null $description = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IamRoleResponse;

    /**
     * @api
     *
     * @param string $id the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamRoleResponse;

    /**
     * @api
     *
     * @param string $id the role's ID
     * @param string|Omitted|null $description the role's new description
     * @param string $name the role's new name, unique in the organization without regard to case
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string|Omitted|null $description = Omitted::VALUE,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamRoleResponse;

    /**
     * @api
     *
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<IamRole>
     *
     * @throws APIException
     */
    public function list(
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): IamRoleResponse;
}
