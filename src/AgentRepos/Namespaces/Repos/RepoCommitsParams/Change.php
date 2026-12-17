<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type ChangeShape = array{
 *   path: string,
 *   contentBase64?: string|null,
 *   delete?: bool|null,
 *   executable?: bool|null,
 * }
 */
final class Change implements BaseModel
{
    /** @use SdkModel<ChangeShape> */
    use SdkModel;

    /**
     * file path inside the repository.
     */
    #[Required]
    public string $path;

    /**
     * new file content, standard base64 with padding; ignored when delete is true.
     */
    #[Optional('content_base64')]
    public ?string $contentBase64;

    /**
     * true to delete the file.
     */
    #[Optional]
    public ?bool $delete;

    /**
     * true to set the executable bit on the file.
     */
    #[Optional]
    public ?bool $executable;

    /**
     * `new Change()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Change::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Change)->withPath(...)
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
        ?string $contentBase64 = null,
        ?bool $delete = null,
        ?bool $executable = null,
    ): self {
        $self = new self;

        $self['path'] = $path;

        null !== $contentBase64 && $self['contentBase64'] = $contentBase64;
        null !== $delete && $self['delete'] = $delete;
        null !== $executable && $self['executable'] = $executable;

        return $self;
    }

    /**
     * file path inside the repository.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * new file content, standard base64 with padding; ignored when delete is true.
     */
    public function withContentBase64(string $contentBase64): self
    {
        $self = clone $this;
        $self['contentBase64'] = $contentBase64;

        return $self;
    }

    /**
     * true to delete the file.
     */
    public function withDelete(bool $delete): self
    {
        $self = clone $this;
        $self['delete'] = $delete;

        return $self;
    }

    /**
     * true to set the executable bit on the file.
     */
    public function withExecutable(bool $executable): self
    {
        $self = clone $this;
        $self['executable'] = $executable;

        return $self;
    }
}
