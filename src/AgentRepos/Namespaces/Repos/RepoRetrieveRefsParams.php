<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One item per ref of the repository, sorted by name, with a leading HEAD item describing where HEAD points. HEAD itself is not among the listed refs; it appears only in the leading item.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\ReposService::retrieveRefs()
 *
 * @phpstan-type RepoRetrieveRefsParamsShape = array{namespace: string}
 */
final class RepoRetrieveRefsParams implements BaseModel
{
    /** @use SdkModel<RepoRetrieveRefsParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * `new RepoRetrieveRefsParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoRetrieveRefsParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoRetrieveRefsParams)->withNamespace(...)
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
