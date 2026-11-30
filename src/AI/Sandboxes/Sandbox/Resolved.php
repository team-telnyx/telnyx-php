<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes\Sandbox;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * What actually runs, resolved before the sandbox is placed. Set once the image
 * is resolved.
 *
 * @phpstan-type ResolvedShape = array{
 *   command: list<string>, image: string, workdir: string
 * }
 */
final class Resolved implements BaseModel
{
    /** @use SdkModel<ResolvedShape> */
    use SdkModel;

    /**
     * Final argv.
     *
     * @var list<string> $command
     */
    #[Required(list: 'string')]
    public array $command;

    /**
     * Image pinned by digest: `host/repo@sha256:…`.
     */
    #[Required]
    public string $image;

    /**
     * Final working directory.
     */
    #[Required]
    public string $workdir;

    /**
     * `new Resolved()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Resolved::with(command: ..., image: ..., workdir: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Resolved)->withCommand(...)->withImage(...)->withWorkdir(...)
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
     * @param list<string> $command
     */
    public static function with(
        array $command,
        string $image,
        string $workdir
    ): self {
        $self = new self;

        $self['command'] = $command;
        $self['image'] = $image;
        $self['workdir'] = $workdir;

        return $self;
    }

    /**
     * Final argv.
     *
     * @param list<string> $command
     */
    public function withCommand(array $command): self
    {
        $self = clone $this;
        $self['command'] = $command;

        return $self;
    }

    /**
     * Image pinned by digest: `host/repo@sha256:…`.
     */
    public function withImage(string $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * Final working directory.
     */
    public function withWorkdir(string $workdir): self
    {
        $self = clone $this;
        $self['workdir'] = $workdir;

        return $self;
    }
}
