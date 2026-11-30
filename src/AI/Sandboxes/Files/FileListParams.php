<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Files;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * **Without `list`:** downloads the file at `path` as raw bytes (`application/octet-stream`), following a symlink. Its length is declared in `Content-Length` before the content: **a response shorter than its `Content-Length` was cut** (the sandbox stopped answering, the file shrank while it was read, or the time budget ran out); retry. A file over 64 MiB is `file_too_large`, sent before any content. A directory is `path_type_mismatch` (list it with `list=true`), and so is anything that's neither a file nor a directory (a device, FIFO or socket). Files of at most 1 MiB, pseudo-files included (`/proc`, `/sys`), are read whole inside the sandbox first, so their real length is declared; reading a pseudo-file can use up to 64 MiB of the sandbox's own memory.
 *
 * **With `list=true`:** lists the directory at `path` (a symlink there is followed) as JSON, sorted by name in byte order and paged with `page[number]` and `page[size]`. `.` and `..` aren't listed; hidden entries are. Symlinks inside are listed as `symlink`, with their own size and time, never followed; devices, FIFOs and sockets are `other`. A directory with more than 100000 entries is `directory_too_large`. Each page is a fresh listing, so entries can move between pages while the directory changes. Names that aren't valid UTF-8 are shown with each invalid byte replaced by U+FFFD, so they can't be addressed through these endpoints (use an exec). Listing a file is `path_type_mismatch`.
 *
 * `path` is absolute, at most 4096 bytes in UTF-8, and must be valid UTF-8 once percent-decoded; it's taken as the sandbox's kernel resolves it (`.`, `..` and `//` included). A path holding a NUL byte is `invalid_path`.
 *
 * The sandbox must be running (else `sandbox_not_running`); file calls keep working during the stop's grace period, so you can fetch results from a sandbox that's ending. They run as the sandbox's own user, with its permissions: what that user may not do, or a read-only file system, is `permission_denied`. Another refusal by the sandbox's file system (no space, a name too long, a busy file or mount point, a symlink loop, an I/O error) is `file_operation_failed`, with a fixed text naming the reason. File calls don't count as activity for `idle_timeout`.
 *
 * Each call has a 64 MiB limit and a time budget of about 12 s for its whole transfer, so a full-size file needs about 5.3 MiB/s between you and the API to read, and about 6.4 MiB/s to write (a write's body must arrive 2 s before the budget ends). Move larger data through Cloud Storage from an exec.
 *
 * @see Telnyx\Services\AI\Sandboxes\FilesService::list()
 *
 * @phpstan-type FileListParamsShape = array{
 *   path: string, list?: bool|null, pageNumber?: int|null, pageSize?: int|null
 * }
 */
final class FileListParams implements BaseModel
{
    /** @use SdkModel<FileListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     */
    #[Required]
    public string $path;

    /**
     * List the directory at `path` instead.
     */
    #[Optional]
    public ?bool $list;

    /**
     * Page number (1-based).
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Number of items per page (max 100).
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * `new FileListParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FileListParams::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FileListParams)->withPath(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string $path,
        ?bool $list = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        $self['path'] = $path;

        null !== $list && $self['list'] = $list;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * List the directory at `path` instead.
     */
    public function withList(bool $list): self
    {
        $self = clone $this;
        $self['list'] = $list;

        return $self;
    }

    /**
     * Page number (1-based).
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * Number of items per page (max 100).
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }
}
