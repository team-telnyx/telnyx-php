<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\IamRole;
use Telnyx\Iam\Roles\IamRoleResponse;
use Telnyx\Iam\Roles\RoleCreateParams;
use Telnyx\Iam\Roles\RoleListParams;
use Telnyx\Iam\Roles\RoleUpdateParams;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface RolesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|RoleCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamRoleResponse>
     *
     * @throws APIException
     */
    public function create(
        array|RoleCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamRoleResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the role's ID
     * @param array<string,mixed>|RoleUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamRoleResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|RoleUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RoleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamRole>>
     *
     * @throws APIException
     */
    public function list(
        array|RoleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamRoleResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
