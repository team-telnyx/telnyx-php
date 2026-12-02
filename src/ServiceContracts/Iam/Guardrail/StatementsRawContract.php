<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\Iam\Guardrail;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatement;
use Telnyx\Iam\Guardrail\Statements\GuardrailStatementResponse;
use Telnyx\Iam\Guardrail\Statements\StatementCreateParams;
use Telnyx\Iam\Guardrail\Statements\StatementListParams;
use Telnyx\Iam\Guardrail\Statements\StatementUpdateParams;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StatementsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|StatementCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<GuardrailStatementResponse>
     *
     * @throws APIException
     */
    public function create(
        array|StatementCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $statementID the guardrail statement's ID
     * @param array<string,mixed>|StatementUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|StatementListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<GuardrailStatement>>
     *
     * @throws APIException
     */
    public function list(
        array|StatementListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;
}
