<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\IamRole;
use Telnyx\Iam\Roles\IamRoleResponse;
use Telnyx\Iam\Roles\RoleCreateParams;
use Telnyx\Iam\Roles\RoleListParams;
use Telnyx\Iam\Roles\RoleUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\RolesRawContract;

/**
 * Named sets of statements that the organization gives to users and service accounts with grants.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class RolesRawService implements RolesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a role with a name and an optional description. The name must be unique in the organization, without regard to case. A new role allows nothing until it has a statement. Add statements with `POST /v2/iam/roles/{role_id}/statements`, and give the role to users and service accounts with `POST /v2/iam/grants`.
     *
     * Its action is `iam_roles.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{name: string, description?: string|null}|RoleCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamRoleResponse>
     *
     * @throws APIException
     */
    public function create(
        array|RoleCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RoleCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'iam/roles',
            body: (object) $parsed,
            options: $options,
            convert: IamRoleResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns one of the organization's roles. A role of another organization answers `404`.
     *
     * Its action is `iam_roles.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/roles/%1$s', $id],
            options: $requestOptions,
            convert: IamRoleResponse::class,
        );
    }

    /**
     * @api
     *
     * Changes a role's name, its description, or both. A field left out keeps its value. What a role allows is changed through its statements.
     *
     * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $id the role's ID
     * @param array{description?: string|null, name?: string}|RoleUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RoleUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['iam/roles/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: IamRoleResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the organization's roles, newest first.
     *
     * Its action is `iam_roles.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{pageNumber?: int, pageSize?: int}|RoleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamRole>>
     *
     * @throws APIException
     */
    public function list(
        array|RoleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RoleListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/roles',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: IamRole::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes a role and its statements. A role that is still granted to a user or a service account cannot be deleted and answers `409`, so revoke its grants first.
     *
     * Its action is `iam_roles.delete`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/roles/%1$s', $id],
            options: $requestOptions,
            convert: IamRoleResponse::class,
        );
    }
}
