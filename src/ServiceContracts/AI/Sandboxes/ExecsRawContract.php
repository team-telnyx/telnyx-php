<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes;

use Telnyx\AI\Sandboxes\Execs\Exec;
use Telnyx\AI\Sandboxes\Execs\ExecCreateParams;
use Telnyx\AI\Sandboxes\Execs\ExecKillParams;
use Telnyx\AI\Sandboxes\Execs\ExecListParams;
use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\AI\Sandboxes\Execs\ExecRetrieveParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ExecsRawContract
{
    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array<string,mixed>|ExecCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function create(
        string $sandboxID,
        array|ExecCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param array<string,mixed>|ExecRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function retrieve(
        string $execID,
        array|ExecRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array<string,mixed>|ExecListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<Exec>>
     *
     * @throws APIException
     */
    public function list(
        string $sandboxID,
        array|ExecListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param array<string,mixed>|ExecKillParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function kill(
        string $execID,
        array|ExecKillParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
