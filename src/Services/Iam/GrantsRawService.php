<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Grants\GrantCreateParams;
use Telnyx\Iam\Grants\GrantCreateParams\PrincipalType;
use Telnyx\Iam\Grants\GrantListParams;
use Telnyx\Iam\Grants\GrantListParams\FilterPrincipalType;
use Telnyx\Iam\Grants\IamGrant;
use Telnyx\Iam\Grants\IamGrantResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\GrantsRawContract;

/**
 * Which users and service accounts hold which roles.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class GrantsRawService implements GrantsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Grants a role to a user, a service account, or a Mission Control organization group of the organization. A principal can hold at most 10 roles, and the organization owner cannot hold grants. Groups and their active members sync from Mission Control every five minutes, keeping their Mission Control UUIDs.
     *
     * Its action is `iam_grants.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   principalID: string,
     *   principalType: PrincipalType|value-of<PrincipalType>,
     *   roleID: string,
     * }|GrantCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamGrantResponse>
     *
     * @throws APIException
     */
    public function create(
        array|GrantCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = GrantCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'iam/grants',
            body: (object) $parsed,
            options: $options,
            convert: IamGrantResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the organization's grants, newest first. Filter by role to see who holds it, or by principal to see the roles a user or a service account holds.
     *
     * Its action is `iam_grants.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   filterPrincipalID?: string,
     *   filterPrincipalType?: FilterPrincipalType|value-of<FilterPrincipalType>,
     *   filterRoleID?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|GrantListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<IamGrant>>
     *
     * @throws APIException
     */
    public function list(
        array|GrantListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = GrantListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/grants',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterPrincipalID' => 'filter[principal_id]',
                    'filterPrincipalType' => 'filter[principal_type]',
                    'filterRoleID' => 'filter[role_id]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: IamGrant::class,
            page: DefaultFlatPagination::class,
        );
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
     * @return BaseResponse<IamGrantResponse>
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
            path: ['iam/grants/%1$s', $id],
            options: $requestOptions,
            convert: IamGrantResponse::class,
        );
    }
}
