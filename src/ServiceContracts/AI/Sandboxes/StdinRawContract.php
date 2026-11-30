<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes;

use Telnyx\AI\Sandboxes\SandboxRespData;
use Telnyx\AI\Sandboxes\Stdin\StdinCloseParams;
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
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array<string,mixed>|StdinCloseParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SandboxRespData>
     *
     * @throws APIException
     */
    public function close(
        string $sandboxID,
        array|StdinCloseParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
