<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\Guardrail;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatement;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementResponse;
use Telnyx\Iam\Guardrail\Statements\StatementCreateParams\Effect;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type GuardrailStatementConditionsShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StatementsContract
{
    /**
     * @api
     *
     * @param list<string> $actions Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number.*`, which covers every action ID that starts with `number.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape $conditions
     * @param Effect|value-of<Effect> $effect whether the statement allows or denies its actions
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        array $actions,
        GuardrailStatementConditions|array|null $conditions = null,
        Effect|string $effect = 'allow',
        RequestOptions|array|null $requestOptions = null,
    ): GuardrailStatementResponse;

    /**
     * @api
     *
     * @param string $statementID the guardrail statement's ID
     * @param list<string> $actions Exact action IDs from `GET /v2/iam/actions`, wildcards such as `number.*`, which covers every action ID that starts with `number.`, or `*`, which covers every action. Every entry must match the catalog. Duplicates are removed.
     * @param \Telnyx\Iam\Guardrail\Statements\StatementUpdateParams\Effect|value-of<\Telnyx\Iam\Guardrail\Statements\StatementUpdateParams\Effect> $effect whether the statement allows or denies its actions
     * @param GuardrailStatementConditions|GuardrailStatementConditionsShape $conditions Omitting conditions or auth_methods on replacement clears the existing condition. Null conditions are invalid.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $statementID,
        array $actions,
        \Telnyx\Iam\Guardrail\Statements\StatementUpdateParams\Effect|string $effect,
        GuardrailStatementConditions|array|null $conditions = null,
        RequestOptions|array|null $requestOptions = null,
    ): GuardrailStatementResponse;

    /**
     * @api
     *
     * @param int $pageNumber the page to return, counting from 1
     * @param int $pageSize the number of results per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<GuardrailStatement>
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
     * @param string $statementID the guardrail statement's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $statementID,
        RequestOptions|array|null $requestOptions = null
    ): GuardrailStatementResponse;
}
