<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Files;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Writes the raw request body to the file at `path`, whatever its `Content-Type`: `201` with the file's entry when it was created, `200` when it replaced one. **The file is replaced in one step:** readers see the whole old content or the whole new content, and a write that fails or is cut off (the client leaves, the body is too large, the time runs out) leaves the file exactly as it was. Missing parent directories are created (`0755`) once the whole body has arrived. A new file gets `0644`; a replaced one keeps its permission bits. A write through a symlink writes the file it points to and keeps the link, even when that file doesn't exist yet.
 *
 * **Permissions:** a write needs permission to write both the file and its directory (`permission_denied` otherwise: a file you own in a directory you can't write can still be changed with an exec), and a non-root writer becomes the replaced file's owner; root keeps the old owner. **Costs:** an overwrite needs room for both copies until the new one replaces the old; hard links to the old file keep the old content, and processes holding it open keep reading it. Files the sandbox mounts itself (`/etc/hosts`, `/etc/resolv.conf`, `/etc/hostname`) can't be replaced this way (`file_operation_failed`; use an exec).
 *
 * A directory at `path`, or something that's neither a file nor a directory (a device, FIFO or socket, which is kept), is `path_type_mismatch`; so is a `path` ending in `/`, or a parent that's a file. A `path` ending in `.` or `..`, or under the reserved `/.telnyx` directory, is `invalid_path`.
 *
 * **Size and time:** up to 64 MiB. A declared `Content-Length` over it is `file_too_large` before anything is sent to the sandbox; a body without one is refused as soon as it passes it. The body must be complete 2 s before the call's time budget ends: a body still arriving then is `408` (code 10008), and the file is unchanged. **A `503` after the whole body was sent may have written the file**; retrying writes the same content again, which is harmless.
 *
 * **With `directory=true`** and an empty body (else `400`): creates the directory at `path` with any missing parents, `201`, or `200` if a directory was already there; trailing slashes are ignored, and a file in the way is `path_type_mismatch`.
 *
 * Send an `Idempotency-Key`: a retry with the same key, path, flags and body gets the stored answer, and nothing is written again; a different request with it is `idempotency_key_reused`.
 *
 * `path` is absolute, at most 4096 bytes in UTF-8, and must be valid UTF-8 once percent-decoded; it's taken as the sandbox's kernel resolves it (`.`, `..` and `//` included). A path holding a NUL byte is `invalid_path`.
 *
 * The sandbox must be running (else `sandbox_not_running`); file calls keep working during the stop's grace period, so you can fetch results from a sandbox that's ending. They run as the sandbox's own user, with its permissions: what that user may not do, or a read-only file system, is `permission_denied`. Another refusal by the sandbox's file system (no space, a name too long, a busy file or mount point, a symlink loop, an I/O error) is `file_operation_failed`, with a fixed text naming the reason. File calls don't count as activity for `idle_timeout`.
 *
 * Each call has a 64 MiB limit and a time budget of about 12 s for its whole transfer, so a full-size file needs about 5.3 MiB/s between you and the API to read, and about 6.4 MiB/s to write (a write's body must arrive 2 s before the budget ends). Move larger data through Cloud Storage from an exec.
 *
 * @see Telnyx\Services\AI\Sandboxes\FilesService::create()
 *
 * @phpstan-type FileCreateParamsShape = array{
 *   path: string, directory?: bool|null, idempotencyKey?: string|null
 * }
 */
final class FileCreateParams implements BaseModel
{
    /** @use SdkModel<FileCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Absolute path inside the sandbox, e.g. `/app/out.txt`, at most 4096 bytes in UTF-8.
     */
    #[Required]
    public string $path;

    /**
     * Create a directory at `path` (send an empty body).
     */
    #[Optional]
    public ?bool $directory;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new FileCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FileCreateParams::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FileCreateParams)->withPath(...)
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
        ?bool $directory = null,
        ?string $idempotencyKey = null
    ): self {
        $self = new self;

        $self['path'] = $path;

        null !== $directory && $self['directory'] = $directory;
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
     * Create a directory at `path` (send an empty body).
     */
    public function withDirectory(bool $directory): self
    {
        $self = clone $this;
        $self['directory'] = $directory;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
