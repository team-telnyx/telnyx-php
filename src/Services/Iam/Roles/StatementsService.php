<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\Roles;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Roles\Statements\RoleStatement;
use Telnyx\Iam\Roles\Statements\RoleStatementResponse;
use Telnyx\Iam\Roles\Statements\StatementCreateParams\Effect;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\Roles\StatementsContract;

/**
 * The statements of a role, each allowing or denying a list of actions.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class StatementsService implements StatementsContract
{
    /**
     * @api
     */
    public StatementsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new StatementsRawService($client);
    }

    /**
     * @api
     *
     * Adds one statement to a role. A statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number_order.*`, or `*`. Every entry must match the catalog, and there is no upper limit on the number of entries. A role can hold both an allow and a deny, such as an allow of `number.*` and a deny of `number.delete`. A change applies to new requests within five seconds.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_roles.update`. Other users and service account tokens get `403`.
     *
     * @param string $roleID the role's ID
     * @param list<string> $actions Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param Effect|value-of<Effect> $effect whether the statement allows or denies its actions
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $roleID,
        array $actions,
        Effect|string $effect = 'allow',
        RequestOptions|array|null $requestOptions = null,
    ): RoleStatementResponse {
        $params = ['actions' => $actions, 'effect' => $effect];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($roleID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces a statement's effect and actions. Both are required. A change applies to new requests within five seconds.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_roles.update`. Other users and service account tokens get `403`.
     *
     * @param string $statementID path param: The statement's ID
     * @param string $roleID path param: The role's ID
     * @param list<string> $actions Body param: Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number_order.*`, which covers every action ID that starts with `number_order.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param \Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect|value-of<\Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect> $effect body param: Whether the statement allows or denies its actions
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $statementID,
        string $roleID,
        array $actions,
        \Telnyx\Iam\Roles\Statements\StatementUpdateParams\Effect|string $effect,
        RequestOptions|array|null $requestOptions = null,
    ): RoleStatementResponse {
        $params = ['roleID' => $roleID, 'actions' => $actions, 'effect' => $effect];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($statementID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists a role's statements, oldest first.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_roles.read`. Other users and service account tokens get `403`.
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
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($roleID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes one statement from a role. A role without statements allows nothing.
     *
     * Only the organization owner can call this endpoint. Its action is `iam_roles.update`. Other users and service account tokens get `403`.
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
    ): RoleStatementResponse {
        $params = ['roleID' => $roleID];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($statementID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
