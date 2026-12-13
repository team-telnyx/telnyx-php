<?php

declare(strict_types=1);

namespace Telnyx\Services\Iam\Guardrail;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatement;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementResponse;
use Telnyx\Iam\Guardrail\Statements\StatementCreateParams;
use Telnyx\Iam\Guardrail\Statements\StatementCreateParams\Effect;
use Telnyx\Iam\Guardrail\Statements\StatementListParams;
use Telnyx\Iam\Guardrail\Statements\StatementUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Iam\Guardrail\StatementsRawContract;

/**
 * Statements on the whole organization that every request must pass while IAM is enabled, the owner's included.
 *
 * @phpstan-import-type GuardrailStatementConditionsShape from \Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions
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
     * Adds one statement to the organization's guardrail. A statement has an effect, `allow` unless it says `deny`, and a list of actions: exact action IDs, wildcards such as `number.*`, or `*`. Every entry must match the catalog. Start with an allow of `*` and add denies.
     *
     * While the organization has enabled IAM, every request in it must pass the guardrail, the organization owner's included: a guardrail statement must allow the request's action, and none may deny it. The seven actions a signed-in user always keeps are exempt, except for the owner. An organization without statements has no guardrail. The guardrail only takes away: it never allows more than roles and API key scopes allow. A request sent into a managed organization with `X-Managed-Account-Id` must pass the managed organization's guardrail instead of the sender's own, when the managed organization has enabled IAM, whether or not the sender's organization has. The sender's own guardrail still decides `managed_account.impersonate`.
     *
     * A change that would leave the guardrail not allowing `iam_guardrail.update` answers `422`, so the first statement must allow it, for example with an allow of `*`.
     *
     * Its action is `iam_guardrail.update`.
     *
     * @param array{
     *   actions: list<string>,
     *   conditions?: GuardrailStatementConditions|GuardrailStatementConditionsShape,
     *   effect?: Effect|value-of<Effect>,
     * }|StatementCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<GuardrailStatementResponse>
     *
     * @throws APIException
     */
    public function create(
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
            path: 'iam/guardrail/statements',
            body: (object) $parsed,
            options: $options,
            convert: GuardrailStatementResponse::class,
        );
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
     * @param array{
     *   actions: list<string>,
     *   effect: StatementUpdateParams\Effect|value-of<StatementUpdateParams\Effect>,
     *   conditions?: GuardrailStatementConditions|GuardrailStatementConditionsShape,
     * }|StatementUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<GuardrailStatementResponse>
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

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['iam/guardrail/statements/%1$s', $statementID],
            body: (object) $parsed,
            options: $options,
            convert: GuardrailStatementResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the statements of the organization's guardrail, oldest first. An organization without statements has no guardrail.
     *
     * Its action is `iam_guardrail.read`.
     *
     * @param array{pageNumber?: int, pageSize?: int}|StatementListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<GuardrailStatement>>
     *
     * @throws APIException
     */
    public function list(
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
            path: 'iam/guardrail/statements',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: GuardrailStatement::class,
            page: DefaultFlatPagination::class,
        );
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
     * @return BaseResponse<GuardrailStatementResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $statementID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['iam/guardrail/statements/%1$s', $statementID],
            options: $requestOptions,
            convert: GuardrailStatementResponse::class,
        );
    }
}
