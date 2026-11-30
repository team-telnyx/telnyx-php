<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\Roles;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\Statements\RoleStatement;
use Telnyx\Iam\Roles\Statements\RoleStatementResponse;
use Telnyx\Iam\Roles\Statements\StatementCreateParams;
use Telnyx\Iam\Roles\Statements\StatementDeleteParams;
use Telnyx\Iam\Roles\Statements\StatementListParams;
use Telnyx\Iam\Roles\Statements\StatementUpdateParams;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StatementsRawContract
{
    /**
     * @api
     *
     * @param string $roleID the role's ID
     * @param array<string,mixed>|StatementCreateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $statementID path param: The statement's ID
     * @param array<string,mixed>|StatementUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $roleID the role's ID
     * @param array<string,mixed>|StatementListParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $statementID the statement's ID
     * @param array<string,mixed>|StatementDeleteParams $params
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
    ): BaseResponse;
}
