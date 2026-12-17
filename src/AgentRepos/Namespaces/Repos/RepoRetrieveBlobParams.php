<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Answers the raw bytes of the blob that hash names, as application/octet-stream. A hash that names a commit, tree or tag is 404.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveBlob()
 *
 * @phpstan-type RepoRetrieveBlobParamsShape = array{
 *   namespace: string, name: string
 * }
 */
final class RepoRetrieveBlobParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveBlobParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $name;

    /**
     * `new RepoRetrieveBlobParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveBlobParams::with(namespace: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveBlobParams)->withNamespace(...)->withName(...)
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
    public static function with(string $namespace, string $name): self
    {
        $self = new self;

        $self['namespace'] = $namespace;
        $self['name'] = $name;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
