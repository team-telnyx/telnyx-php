<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Files;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type FileEntryShape from \Telnyx\AI\Sandboxes\Files\FileEntry
 *
 * @phpstan-type FileNewResponseShape = array{data: FileEntry|FileEntryShape}
 */
final class FileNewResponse implements BaseModel
{
    /** @use SdkModel<FileNewResponseShape> */
    use SdkModel;

    /**
     * A file or directory inside the sandbox.
     */
    #[Required]
    public FileEntry $data;

    /**
     * `new FileNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FileNewResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FileNewResponse)->withData(...)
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
     *
     * @param FileEntry|FileEntryShape $data
     */
    public static function with(FileEntry|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * A file or directory inside the sandbox.
     *
     * @param FileEntry|FileEntryShape $data
     */
    public function withData(FileEntry|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
