<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Files;

use Telnyx\AI\Sandboxes\Files\FileEntry\Type;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A file or directory inside the sandbox.
 *
 * @phpstan-type FileEntryShape = array{
 *   modifiedAt: \DateTimeInterface,
 *   name: string,
 *   path: string,
 *   sizeBytes: int,
 *   type: Type|value-of<Type>,
 * }
 */
final class FileEntry implements BaseModel
{
    /** @use SdkModel<FileEntryShape> */
    use SdkModel;

    /**
     * Last modification time, by the sandbox's own clock, shown within years 1–9999.
     */
    #[Required('modified_at')]
    public \DateTimeInterface $modifiedAt;

    /**
     * Base name, e.g. `out.txt`.
     */
    #[Required]
    public string $name;

    /**
     * Absolute path, e.g. `/app/out.txt`.
     */
    #[Required]
    public string $path;

    /**
     * The size the sandbox's file system reports for the entry itself, in bytes: a file's length, a symlink's target string, a directory's own size (often 4096).
     */
    #[Required('size_bytes')]
    public int $sizeBytes;

    /**
     * What the path is: a regular `file`, a `directory`, a `symlink`, or `other`
     * (a device, FIFO or socket).
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new FileEntry()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FileEntry::with(
     *   modifiedAt: ..., name: ..., path: ..., sizeBytes: ..., type: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FileEntry)
     *   ->withModifiedAt(...)
     *   ->withName(...)
     *   ->withPath(...)
     *   ->withSizeBytes(...)
     *   ->withType(...)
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
     * @param Type|value-of<Type> $type
     */
    public static function with(
        \DateTimeInterface $modifiedAt,
        string $name,
        string $path,
        int $sizeBytes,
        Type|string $type,
    ): self {
        $self = new self;

        $self['modifiedAt'] = $modifiedAt;
        $self['name'] = $name;
        $self['path'] = $path;
        $self['sizeBytes'] = $sizeBytes;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Last modification time, by the sandbox's own clock, shown within years 1–9999.
     */
    public function withModifiedAt(\DateTimeInterface $modifiedAt): self
    {
        $self = clone $this;
        $self['modifiedAt'] = $modifiedAt;

        return $self;
    }

    /**
     * Base name, e.g. `out.txt`.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Absolute path, e.g. `/app/out.txt`.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * The size the sandbox's file system reports for the entry itself, in bytes: a file's length, a symlink's target string, a directory's own size (often 4096).
     */
    public function withSizeBytes(int $sizeBytes): self
    {
        $self = clone $this;
        $self['sizeBytes'] = $sizeBytes;

        return $self;
    }

    /**
     * What the path is: a regular `file`, a `directory`, a `symlink`, or `other`
     * (a device, FIFO or socket).
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
