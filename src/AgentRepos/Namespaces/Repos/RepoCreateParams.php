<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Creates one repository and mints its first write token. The token plaintext is shown once in this answer and never stored.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::create()
 *
 * @phpstan-type RepoCreateParamsShape = array{
 *   name: string,
 *   defaultBranch?: string|null,
 *   description?: string|null,
 *   readOnly?: bool|null,
 * }
 */
final class RepoCreateParams implements BaseModel
{
    /** @use SdkModel<RepoCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     */
    #[Required]
    public string $name;

    /**
     * named without its refs/heads/ prefix.
     */
    #[Optional('default_branch')]
    public ?string $defaultBranch;

    #[Optional]
    public ?string $description;

    #[Optional('read_only')]
    public ?bool $readOnly;

    /**
     * `new RepoCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoCreateParams)->withName(...)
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
        string $name,
        ?string $defaultBranch = null,
        ?string $description = null,
        ?bool $readOnly = null,
    ): self {
        $self = new self;

        $self['name'] = $name;

        null !== $defaultBranch && $self['defaultBranch'] = $defaultBranch;
        null !== $description && $self['description'] = $description;
        null !== $readOnly && $self['readOnly'] = $readOnly;

        return $self;
    }

    /**
     * 2 to 63 characters of letters, digits, '.', '_' and '-', starting with a letter or digit.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * named without its refs/heads/ prefix.
     */
    public function withDefaultBranch(string $defaultBranch): self
    {
        $self = clone $this;
        $self['defaultBranch'] = $defaultBranch;

        return $self;
    }

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }
}
