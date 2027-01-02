<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetLogResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   authorEmail?: string|null,
 *   authorName?: string|null,
 *   authoredAt?: \DateTimeInterface|null,
 *   committedAt?: \DateTimeInterface|null,
 *   committerEmail?: string|null,
 *   committerName?: string|null,
 *   hash?: string|null,
 *   message?: string|null,
 *   parents?: list<string>|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    #[Optional('author_email')]
    public ?string $authorEmail;

    #[Optional('author_name')]
    public ?string $authorName;

    #[Optional('authored_at')]
    public ?\DateTimeInterface $authoredAt;

    #[Optional('committed_at')]
    public ?\DateTimeInterface $committedAt;

    #[Optional('committer_email')]
    public ?string $committerEmail;

    #[Optional('committer_name')]
    public ?string $committerName;

    /**
     * the 40 hex hash of the commit.
     */
    #[Optional]
    public ?string $hash;

    #[Optional]
    public ?string $message;

    /**
     * the hashes of the commit's parents, first parent first.
     *
     * @var list<string>|null $parents
     */
    #[Optional(list: 'string')]
    public ?array $parents;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $parents
     */
    public static function with(
        ?string $authorEmail = null,
        ?string $authorName = null,
        ?\DateTimeInterface $authoredAt = null,
        ?\DateTimeInterface $committedAt = null,
        ?string $committerEmail = null,
        ?string $committerName = null,
        ?string $hash = null,
        ?string $message = null,
        ?array $parents = null,
    ): self {
        $self = new self;

        null !== $authorEmail && $self['authorEmail'] = $authorEmail;
        null !== $authorName && $self['authorName'] = $authorName;
        null !== $authoredAt && $self['authoredAt'] = $authoredAt;
        null !== $committedAt && $self['committedAt'] = $committedAt;
        null !== $committerEmail && $self['committerEmail'] = $committerEmail;
        null !== $committerName && $self['committerName'] = $committerName;
        null !== $hash && $self['hash'] = $hash;
        null !== $message && $self['message'] = $message;
        null !== $parents && $self['parents'] = $parents;

        return $self;
    }

    public function withAuthorEmail(string $authorEmail): self
    {
        $self = clone $this;
        $self['authorEmail'] = $authorEmail;

        return $self;
    }

    public function withAuthorName(string $authorName): self
    {
        $self = clone $this;
        $self['authorName'] = $authorName;

        return $self;
    }

    public function withAuthoredAt(\DateTimeInterface $authoredAt): self
    {
        $self = clone $this;
        $self['authoredAt'] = $authoredAt;

        return $self;
    }

    public function withCommittedAt(\DateTimeInterface $committedAt): self
    {
        $self = clone $this;
        $self['committedAt'] = $committedAt;

        return $self;
    }

    public function withCommitterEmail(string $committerEmail): self
    {
        $self = clone $this;
        $self['committerEmail'] = $committerEmail;

        return $self;
    }

    public function withCommitterName(string $committerName): self
    {
        $self = clone $this;
        $self['committerName'] = $committerName;

        return $self;
    }

    /**
     * the 40 hex hash of the commit.
     */
    public function withHash(string $hash): self
    {
        $self = clone $this;
        $self['hash'] = $hash;

        return $self;
    }

    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * the hashes of the commit's parents, first parent first.
     *
     * @param list<string> $parents
     */
    public function withParents(array $parents): self
    {
        $self = clone $this;
        $self['parents'] = $parents;

        return $self;
    }
}
