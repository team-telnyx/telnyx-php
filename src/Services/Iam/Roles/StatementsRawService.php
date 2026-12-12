<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\Roles;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\Statements\RoleStatement;
use Telnyx\Iam\Roles\Statements\RoleStatementConditions;
use Telnyx\Iam\Roles\Statements\RoleStatementResponse;
use Telnyx\Iam\Roles\Statements\StatementCreateParams;
use Telnyx\Iam\Roles\Statements\StatementCreateParams\Effect;
use Telnyx\Iam\Roles\Statements\StatementDeleteParams;
use Telnyx\Iam\Roles\Statements\StatementListParams;
use Telnyx\Iam\Roles\Statements\StatementUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\Roles\StatementsRawContract;

/**
 * The statements of a role, each allowing or denying a list of actions.
 *
 * @phpstan-import-type RoleStatementConditionsShape from \Telnyx\Iam\Roles\Statements\RoleStatementConditions
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class StatementsRawService implements StatementsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Adds one statement to a role. A statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number_order.*`, or `*`. Every entry must match the catalog, and there is no upper limit on the number of entries. A role can hold both an allow and a deny, such as an allow of `number.*` and a deny of `number.delete`. A statement can also carry `conditions.ip`, a list of IPv4 or IPv6 addresses or CIDR ranges, and then applies only to requests from those addresses. A change applies to new requests within five seconds.
     *
     * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $roleID the role's ID
     * @param array{
     *   actions: list<string>,
     *   conditions?: RoleStatementConditions|RoleStatementConditionsShape,
     *   effect?: Effect|value-of<Effect>,
     * }|StatementCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RoleStatementResponse>
     *
     * @throws APIException
     */
    public function create(
        string $roleID,
        array|StatementCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StatementCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['iam/roles/%1$s/statements', $roleID],
            body: (object) $parsed,
            options: $options,
            convert: RoleStatementResponse::class,
        );
    }

    /**
     * @api
     *
     * Replaces a statement's effect, actions, and conditions. `effect` and `actions` are required, and leaving out `conditions` clears them. A change applies to new requests within five seconds.
     *
     * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $statementID path param: The statement's ID
     * @param array{
     *   roleID: string,
     *   actions: list<string>,
     *   effect: StatementUpdateParams\Effect|value-of<StatementUpdateParams\Effect>,
     *   conditions?: RoleStatementConditions|RoleStatementConditionsShape,
     * }|StatementUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RoleStatementResponse>
     *
     * @throws APIException
     */
    public function update(
        string $statementID,
        array|StatementUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StatementUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $roleID = $parsed['roleID'];
        unset($parsed['roleID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['iam/roles/%1$s/statements/%2$s', $roleID, $statementID],
            body: (object) array_diff_key($parsed, array_flip(['roleID'])),
            options: $options,
            convert: RoleStatementResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists a role's statements, oldest first.
     *
     * Its action is `iam_roles.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $roleID the role's ID
     * @param array{pageNumber?: int, pageSize?: int}|StatementListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<RoleStatement>>
     *
     * @throws APIException
     */
    public function list(
        string $roleID,
        array|StatementListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StatementListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['iam/roles/%1$s/statements', $roleID],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: RoleStatement::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes one statement from a role. A role without statements allows nothing.
     *
     * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $statementID the statement's ID
     * @param array{roleID: string}|StatementDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RoleStatementResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $statementID,
        array|StatementDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = StatementDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $roleID = $parsed['roleID'];
        unset($parsed['roleID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/roles/%1$s/statements/%2$s', $roleID, $statementID],
            options: $options,
            convert: RoleStatementResponse::class,
        );
    }
}
