<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\Roles;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\Statements\RoleStatement;
use Telnyx\Iam\Roles\Statements\RoleStatementConditions;
use Telnyx\Iam\Roles\Statements\RoleStatementResponse;
use Telnyx\Iam\Roles\Statements\StatementCreateParams\Effect;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RoleStatementConditionsShape from \Telnyx\Iam\Roles\Statements\RoleStatementConditions
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StatementsContract
{
    /**
     * @api
     *
     * @param string $roleID the role's ID
     * @param list<string> $actions Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param RoleStatementConditions|RoleStatementConditionsShape $conditions Optional conditions. Without them, the statement applies to every request.
     * @param Effect|value-of<Effect> $effect whether the statement allows or denies its actions
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $roleID,
        array $actions,
        RoleStatementConditions|array|null $conditions = null,
        Effect|string $effect = 'allow',
        RequestOptions|array|null $requestOptions = null,
    ): RoleStatementResponse;

    /**
     * @api
     *
     * @param string $statementID path param: The statement's ID
     * @param string $roleID path param: The role's ID
     * @param list<string> $actions Body param: Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param \Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect|value-of<\Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect> $effect body param: Whether the statement allows or denies its actions
     * @param RoleStatementConditions|RoleStatementConditionsShape $conditions Body param: Optional conditions. Leaving them out clears the statement's conditions.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $statementID,
        string $roleID,
        array $actions,
        \Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect|string $effect,
        RoleStatementConditions|array|null $conditions = null,
        RequestOptions|array|null $requestOptions = null,
    ): RoleStatementResponse;

    /**
     * @api
     *
     * @param string $roleID the role's ID
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<RoleStatement>
     *
     * @throws APIException
     */
    public function list(
        string $roleID,
        int $pageNumber = 1,
        int $pageSize = 25,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $statementID the statement's ID
     * @param string $roleID the role's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $statementID,
        string $roleID,
        RequestOptions|array|null $requestOptions = null,
    ): RoleStatementResponse;
}
