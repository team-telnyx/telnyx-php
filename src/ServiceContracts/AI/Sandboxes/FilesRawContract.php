<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes;

use Telnyx\AI\Sandboxes\Files\FileCreateParams;
use Telnyx\AI\Sandboxes\Files\FileDeleteAllParams;
use Telnyx\AI\Sandboxes\Files\FileEntry;
use Telnyx\AI\Sandboxes\Files\FileListParams;
use Telnyx\AI\Sandboxes\Files\FileNewResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface FilesRawContract
{
    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param string|FileParam $body Body param
     * @param array<string,mixed>|FileCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<FileNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $sandboxID,
        string|FileParam $body,
        array|FileCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param array<string,mixed>|FileListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<FileEntry>>
     *
     * @throws APIException
     */
    public function list(
        string $sandboxID,
        array|FileListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param array<string,mixed>|FileDeleteAllParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAll(
        string $sandboxID,
        array|FileDeleteAllParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
