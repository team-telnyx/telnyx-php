<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes\Execs;

use Telnyx\AI\Sandboxes\Execs\ExecRespData;
use Telnyx\AI\Sandboxes\Execs\Stdin\StdinCloseParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface StdinRawContract
{
    /**
     * @api
     *
     * @param string $execID path param: Exec ID (`exec-…`)
     * @param array<string,mixed>|StdinCloseParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ExecRespData>
     *
     * @throws APIException
     */
    public function close(
        string $execID,
        array|StdinCloseParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
