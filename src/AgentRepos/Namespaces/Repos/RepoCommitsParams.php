<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author;
use Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Writes one commit on a branch for callers that have no git client. The branch's current head is the commit's parent; a branch that does not exist yet is created. Like a push, the object files go first and the manifest is swapped second.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::commits()
 *
 * @phpstan-import-type AuthorShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Author
 * @phpstan-import-type ChangeShape from \Telnyx\AgentRepos\Namespaces\Repos\RepoCommitsParams\Change
 *
 * @phpstan-type RepoCommitsParamsShape = array{
 *   namespace: string,
 *   author: Author|AuthorShape,
 *   branch: string,
 *   changes: list<Change|ChangeShape>,
 *   message: string,
 *   expectedHead?: string|null,
 * }
 */
final class RepoCommitsParams implements BaseModel
{
    /** @use SdkModel<RepoCommitsParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * the identity the commit names as its author and committer.
     */
    #[Required]
    public Author $author;

    /**
     * the branch to commit on; created when it does not exist.
     */
    #[Required]
    public string $branch;

    /** @var list<Change> $changes */
    #[Required(list: Change::class)]
    public array $changes;

    /**
     * the commit message; required.
     */
    #[Required]
    public string $message;

    /**
     * when set, the commit is written only when the branch is at this hash; a stale value is 409.
     */
    #[Optional('expected_head')]
    public ?string $expectedHead;

    /**
     * `new RepoCommitsParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoCommitsParams::with(
     *   namespace: ..., author: ..., branch: ..., changes: ..., message: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoCommitsParams)
     *   ->withNamespace(...)
     *   ->withAuthor(...)
     *   ->withBranch(...)
     *   ->withChanges(...)
     *   ->withMessage(...)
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
     * @param Author|AuthorShape $author
     * @param list<Change|ChangeShape> $changes
     */
    public static function with(
        string $namespace,
        Author|array $author,
        string $branch,
        array $changes,
        string $message,
        ?string $expectedHead = null,
    ): self {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['author'] = $author;
        $self['branch'] = $branch;
        $self['changes'] = $changes;
        $self['message'] = $message;

        null !== $expectedHead && $self['expectedHead'] = $expectedHead;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    /**
     * the identity the commit names as its author and committer.
     *
     * @param Author|AuthorShape $author
     */
    public function withAuthor(Author|array $author): self
    {
        $self = clone $this;
        $self['author'] = $author;

        return $self;
    }

    /**
     * the branch to commit on; created when it does not exist.
     */
    public function withBranch(string $branch): self
    {
        $self = clone $this;
        $self['branch'] = $branch;

        return $self;
    }

    /**
     * @param list<Change|ChangeShape> $changes
     */
    public function withChanges(array $changes): self
    {
        $self = clone $this;
        $self['changes'] = $changes;

        return $self;
    }

    /**
     * the commit message; required.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * when set, the commit is written only when the branch is at this hash; a stale value is 409.
     */
    public function withExpectedHead(string $expectedHead): self
    {
        $self = clone $this;
        $self['expectedHead'] = $expectedHead;

        return $self;
    }
}
