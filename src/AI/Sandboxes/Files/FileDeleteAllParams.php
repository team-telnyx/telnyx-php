<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Files;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Deletes the file, symlink or empty directory at `path`, `204`. A symlink is removed itself, never what it points to. A non-empty directory needs `recursive=true` (else `directory_not_empty`, and nothing is removed), which deletes it with everything under it without following symlinks. Trailing slashes are ignored. A missing path is `404`, a parent that's a file `path_type_mismatch`, and `/`, anything under the reserved `/.telnyx` directory, or a `path` ending in `.` or `..` is `invalid_path`.
 *
 * **A recursive delete that runs out of time** answers `503`, with part of the tree possibly removed; it goes on in the sandbox. A retry continues it, or, if it has finished meanwhile, answers `404`, even with the same `Idempotency-Key`: a `404` there means the delete is done.
 *
 * With an `Idempotency-Key`, a retry after the call completed gets the stored `204`, and nothing is deleted again. A retry that overlaps the first call may answer `404` for a path the first one deleted.
 *
 * `path` is absolute, at most 4096 bytes in UTF-8, and must be valid UTF-8 once percent-decoded; it's taken as the sandbox's kernel resolves it (`.`, `..` and `//` included). A path holding a NUL byte is `invalid_path`.
 *
 * The sandbox must be running (else `sandbox_not_running`); file calls keep working during the stop's grace period, so you can fetch results from a sandbox that's ending. They run as the sandbox's own user, with its permissions: what that user may not do, or a read-only file system, is `permission_denied`. Another refusal by the sandbox's file system (no space, a name too long, a busy file or mount point, a symlink loop, an I/O error) is `file_operation_failed`, with a fixed text naming the reason. File calls don't count as activity for `idle_timeout`.
 *
 * Each call has a 64 MiB limit and a time budget of about 12 s for its whole transfer, so a full-size file needs about 5.3 MiB/s between you and the API to read, and about 6.4 MiB/s to write (a write's body must arrive 2 s before the budget ends). Move larger data through Cloud Storage from an exec.
 *
 * @see Telnyx\Services\AI\Sandboxes\FilesService::deleteAll()
 *
 * @phpstan-type FileDeleteAllParamsShape = array{
 *   path: string, recursive?: bool|null, idempotencyKey?: string|null
 * }
 */
final class FileDeleteAllParams implements BaseModel
{
    /** @use SdkModel<FileDeleteAllParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     */
    #[Required]
    public string $path;

    /**
     * Also delete a non-empty directory's contents.
     */
    #[Optional]
    public ?bool $recursive;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new FileDeleteAllParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FileDeleteAllParams::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FileDeleteAllParams)->withPath(...)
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
        ?bool $recursive = null,
        ?string $idempotencyKey = null
    ): self {
        $self = new self;

        $self['path'] = $path;

        null !== $recursive && $self['recursive'] = $recursive;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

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
     * Also delete a non-empty directory's contents.
     */
    public function withRecursive(bool $recursive): self
    {
        $self = clone $this;
        $self['recursive'] = $recursive;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
