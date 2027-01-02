<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse\Data;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type CommitterShape = array{
 *   date?: \DateTimeInterface|null, email?: string|null, name?: string|null
 * }
 */
final class Committer implements BaseModel
{
    /** @use SdkModel<CommitterShape> */
    use SdkModel;

    /**
     * when the commit was committed, with the offset the commit carries.
     */
    #[Optional]
    public ?\DateTimeInterface $date;

    #[Optional]
    public ?string $email;

    #[Optional]
    public ?string $name;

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
        ?\DateTimeInterface $date = null,
        ?string $email = null,
        ?string $name = null
    ): self {
        $self = new self;

        null !== $date && $self['date'] = $date;
        null !== $email && $self['email'] = $email;
        null !== $name && $self['name'] = $name;

        return $self;
    }

    /**
     * when the commit was committed, with the offset the commit carries.
     */
    public function withDate(\DateTimeInterface $date): self
    {
        $self = clone $this;
        $self['date'] = $date;

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
