<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos\RepoUpdateResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   defaultBranch: string,
 *   description: string|null,
 *   lastPushAt: \DateTimeInterface|null,
 *   name: string,
 *   namespace: string,
 *   readOnly: bool,
 *   remote: string,
 *   source: string|null,
 *   status: string,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * the repository's stable identifier, fixed when the repository is created.
     */
    #[Required]
    public string $id;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * named without its refs/heads/ prefix.
     */
    #[Required('default_branch')]
    public string $defaultBranch;

    /**
     * the repository's description, null when it has none.
     */
    #[Required]
    public ?string $description;

    /**
     * time of the last change to the repository's refs, by a push or by an import, null before the first one.
     */
    #[Required('last_push_at')]
    public ?\DateTimeInterface $lastPushAt;

    #[Required]
    public string $name;

    #[Required]
    public string $namespace;

    #[Required('read_only')]
    public bool $readOnly;

    /**
     * the URL a git client clones and pushes to.
     */
    #[Required]
    public string $remote;

    /**
     * namespace/name of the repository this was forked from, the URL of the git source this was imported from, null otherwise.
     */
    #[Required]
    public ?string $source;

    /**
     * "importing" while the background import runs, "ready" otherwise.
     */
    #[Required]
    public string $status;

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   id: ...,
     *   createdAt: ...,
     *   defaultBranch: ...,
     *   description: ...,
     *   lastPushAt: ...,
     *   name: ...,
     *   namespace: ...,
     *   readOnly: ...,
     *   remote: ...,
     *   source: ...,
     *   status: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withDefaultBranch(...)
     *   ->withDescription(...)
     *   ->withLastPushAt(...)
     *   ->withName(...)
     *   ->withNamespace(...)
     *   ->withReadOnly(...)
     *   ->withRemote(...)
     *   ->withSource(...)
     *   ->withStatus(...)
     *   ->withUpdatedAt(...)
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
        string $id,
        \DateTimeInterface $createdAt,
        string $defaultBranch,
        ?string $description,
        ?\DateTimeInterface $lastPushAt,
        string $name,
        string $namespace,
        bool $readOnly,
        string $remote,
        ?string $source,
        string $status,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['defaultBranch'] = $defaultBranch;
        $self['description'] = $description;
        $self['lastPushAt'] = $lastPushAt;
        $self['name'] = $name;
        $self['namespace'] = $namespace;
        $self['readOnly'] = $readOnly;
        $self['remote'] = $remote;
        $self['source'] = $source;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * the repository's stable identifier, fixed when the repository is created.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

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

    /**
     * the repository's description, null when it has none.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * time of the last change to the repository's refs, by a push or by an import, null before the first one.
     */
    public function withLastPushAt(?\DateTimeInterface $lastPushAt): self
    {
        $self = clone $this;
        $self['lastPushAt'] = $lastPushAt;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }

    /**
     * the URL a git client clones and pushes to.
     */
    public function withRemote(string $remote): self
    {
        $self = clone $this;
        $self['remote'] = $remote;

        return $self;
    }

    /**
     * namespace/name of the repository this was forked from, the URL of the git source this was imported from, null otherwise.
     */
    public function withSource(?string $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * "importing" while the background import runs, "ready" otherwise.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
