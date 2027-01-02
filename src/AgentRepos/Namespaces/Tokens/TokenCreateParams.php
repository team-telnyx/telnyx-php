<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Tokens;

use Telnyx\AgentRepos\Namespaces\Tokens\TokenCreateParams\Scope;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Mints a token for one repository. The plaintext token is shown once, in this answer, and only its digest is stored. A token without an explicit scope defaults to write and one without an explicit ttl defaults to 86400 seconds; ttl must be between 60 seconds and one year.
 *
 * @see Telnyx\Services\AgentRepos\Namespaces\TokensService::create()
 *
 * @phpstan-type TokenCreateParamsShape = array{
 *   repo: string, scope?: null|Scope|value-of<Scope>, ttl?: int|null
 * }
 */
final class TokenCreateParams implements BaseModel
{
    /** @use SdkModel<TokenCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The name of the repository the token may act on.
     */
    #[Required]
    public string $repo;

    /**
     * What the token lets a git client do; read or write. The default is write.
     *
     * @var value-of<Scope>|null $scope
     */
    #[Optional(enum: Scope::class)]
    public ?string $scope;

    /**
     * The lifetime of the token, in seconds; between 60 and one year. The default is 86400, one day.
     */
    #[Optional]
    public ?int $ttl;

    /**
     * `new TokenCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TokenCreateParams::with(repo: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TokenCreateParams)->withRepo(...)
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
     * @param Scope|value-of<Scope>|null $scope
     */
    public static function with(
        string $repo,
        Scope|string|null $scope = null,
        ?int $ttl = null
    ): self {
        $self = new self;

        $self['repo'] = $repo;

        null !== $scope && $self['scope'] = $scope;
        null !== $ttl && $self['ttl'] = $ttl;

        return $self;
    }

    /**
     * The name of the repository the token may act on.
     */
    public function withRepo(string $repo): self
    {
        $self = clone $this;
        $self['repo'] = $repo;

        return $self;
    }

    /**
     * What the token lets a git client do; read or write. The default is write.
     *
     * @param Scope|value-of<Scope> $scope
     */
    public function withScope(Scope|string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The lifetime of the token, in seconds; between 60 and one year. The default is 86400, one day.
     */
    public function withTtl(int $ttl): self
    {
        $self = clone $this;
        $self['ttl'] = $ttl;

        return $self;
    }
}
