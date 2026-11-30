<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Sandboxes;

use Telnyx\AI\Sandboxes\Files\FileEntry;
use Telnyx\AI\Sandboxes\Files\FileNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface FilesContract
{
    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param string|FileParam $body Body param
     * @param string $path Query param: Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     * @param bool $directory query param: Create a directory at `path` (send an empty body)
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $sandboxID,
        string|FileParam $body,
        string $path,
        bool $directory = false,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): FileNewResponse;

    /**
     * @api
     *
     * @param string $sandboxID sandbox ID (`sb-…`)
     * @param string $path Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     * @param bool $list list the directory at `path` instead
     * @param int $pageNumber page number (1-based)
     * @param int $pageSize number of items per page (max 100)
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<FileEntry>
     *
     * @throws APIException
     */
    public function list(
        string $sandboxID,
        string $path,
        bool $list = false,
        int $pageNumber = 1,
        int $pageSize = 20,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $sandboxID path param: Sandbox ID (`sb-…`)
     * @param string $path Query param: Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     * @param bool $recursive query param: Also delete a non-empty directory's contents
     * @param string $idempotencyKey Header param: Optional client-chosen key (e.g. a UUID, at most 255 characters) that makes the call safe to retry. Within 24 h, the same key with the same request returns the stored response instead of acting twice; the same key with a different request fails with `idempotency_key_reused`; a request with a key that's still being processed fails with `request_in_progress`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAll(
        string $sandboxID,
        string $path,
        bool $recursive = false,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
