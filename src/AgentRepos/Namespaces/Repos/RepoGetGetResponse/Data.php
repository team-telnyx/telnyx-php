<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse;

use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse\Data\Author;
use Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse\Data\Committer;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type AuthorShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse\Data\Author
 * @phpstan-import-type CommitterShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoGetGetResponse\Data\Committer
 *
 * @phpstan-type DataShape = array{
 *   author?: null|Author|AuthorShape,
 *   committer?: null|Committer|CommitterShape,
 *   hash?: string|null,
 *   message?: string|null,
 *   parents?: list<string>|null,
 *   tree?: string|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    #[Optional]
    public ?Author $author;

    #[Optional]
    public ?Committer $committer;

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

    /**
     * the 40 hex hash of the commit's root tree.
     */
    #[Optional]
    public ?string $tree;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Author|AuthorShape|null $author
     * @param Committer|CommitterShape|null $committer
     * @param list<string>|null $parents
     */
    public static function with(
        Author|array|null $author = null,
        Committer|array|null $committer = null,
        ?string $hash = null,
        ?string $message = null,
        ?array $parents = null,
        ?string $tree = null,
    ): self {
        $self = new self;

        null !== $author && $self['author'] = $author;
        null !== $committer && $self['committer'] = $committer;
        null !== $hash && $self['hash'] = $hash;
        null !== $message && $self['message'] = $message;
        null !== $parents && $self['parents'] = $parents;
        null !== $tree && $self['tree'] = $tree;

        return $self;
    }

    /**
     * @param Author|AuthorShape $author
     */
    public function withAuthor(Author|array $author): self
    {
        $self = clone $this;
        $self['author'] = $author;

        return $self;
    }

    /**
     * @param Committer|CommitterShape $committer
     */
    public function withCommitter(Committer|array $committer): self
    {
        $self = clone $this;
        $self['committer'] = $committer;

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

    /**
     * the 40 hex hash of the commit's root tree.
     */
    public function withTree(string $tree): self
    {
        $self = clone $this;
        $self['tree'] = $tree;

        return $self;
    }
}
