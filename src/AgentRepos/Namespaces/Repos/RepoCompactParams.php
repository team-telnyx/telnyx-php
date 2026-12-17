<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Merges the repository's pack files into one new pack and swaps the manifest. The change is one conditional write of the manifest: when the repository changed during the compaction, nothing was written and the request may be repeated. A repository with zero or one pack is returned unchanged. The request carries no body; any body is ignored.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::compact()
 *
 * @phpstan-type RepoCompactParamsShape = array{namespace: string}
 */
final class RepoCompactParams implements BaseModel
{
    /** @use SdkModel<RepoCompactParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * `new RepoCompactParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoCompactParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoCompactParams)->withNamespace(...)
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
    public static function with(string $namespace): self
    {
        $self = new self;

        $self['namespace'] = $namespace;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }
}
