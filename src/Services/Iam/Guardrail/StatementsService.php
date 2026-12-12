<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\Guardrail;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatement;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementResponse;
use Telnyx\Iam\Guardrail\Statements\StatementCreateParams\Effect;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\Guardrail\StatementsContract;

/**
 * Statements on the whole organization that every request must pass while IAM is enabled, the owner's included.
 *
 * @phpstan-import-type GuardrailStatementConditionsShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions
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
     * Adds one statement to the organization's guardrail. A statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number.*`, or `*`. Every entry must match the catalog. Start with an allow of `*` and add denies.
     *
     * While the organization has enabled IAM, every request in it must pass the guardrail, the organization owner's included: a guardrail statement must allow the request's action, and none may deny it. The seven actions a signed-in user always keeps are exempt, except for the owner. An organization without statements has no guardrail. The guardrail only takes away: it never allows more than roles and API key scopes allow. A request sent into a managed organization with `X-Managed-Account-Id` must pass the managed organization's guardrail instead of the sender's own, when the managed organization has enabled IAM, whether or not the sender's organization has. The sender's own guardrail still decides `managed_account.impersonate`.
     *
     * A change that would leave the guardrail not allowing `iam_guardrail.update` answers `422`, so the first statement must allow it, for example with an allow of `*`.
     *
     * Its action is `iam_guardrail.update`.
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
    ): GuardrailStatementResponse {
        $params = array_filter(
            [
                'actions' => $actions,
                'conditions' => $conditions ?? Omitted::VALUE,
                'effect' => $effect,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces a guardrail statement's effect and actions. Both are required.
     *
     * A change that would leave the guardrail not allowing `iam_guardrail.update` answers `422`, so the first statement must allow it, for example with an allow of `*`.
     *
     * Its action is `iam_guardrail.update`.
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
    ): GuardrailStatementResponse {
        $params = array_filter(
            [
                'actions' => $actions,
                'effect' => $effect,
                'conditions' => $conditions ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($statementID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the statements of the organization's guardrail, oldest first. An organization without statements has no guardrail.
     *
     * Its action is `iam_guardrail.read`.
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
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes one statement from the organization's guardrail. A guardrail left without statements has no effect.
     *
     * A change that would leave the guardrail not allowing `iam_guardrail.update` answers `422`, so the first statement must allow it, for example with an allow of `*`.
     *
     * Its action is `iam_guardrail.update`.
     *
     * @param string $statementID the guardrail statement's ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $statementID,
        RequestOptions|array|null $requestOptions = null
    ): GuardrailStatementResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($statementID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
