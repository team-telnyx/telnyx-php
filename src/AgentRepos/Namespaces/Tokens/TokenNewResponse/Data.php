<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Tokens\TokenNewResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   id: string, expiresAt: \DateTimeInterface, plaintext: string, scope: string
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The identifier of the token, used to revoke it.
     */
    #[Required]
    public string $id;

    /**
     * The moment the token expires.
     */
    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    /**
     * The plaintext token, shown exactly once.
     */
    #[Required]
    public string $plaintext;

    /**
     * The scope of the token, read or write.
     */
    #[Required]
    public string $scope;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(id: ..., expiresAt: ..., plaintext: ..., scope: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withID(...)->withExpiresAt(...)->withPlaintext(...)->withScope(...)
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
        \DateTimeInterface $expiresAt,
        string $plaintext,
        string $scope
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['expiresAt'] = $expiresAt;
        $self['plaintext'] = $plaintext;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The identifier of the token, used to revoke it.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The moment the token expires.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * The plaintext token, shown exactly once.
     */
    public function withPlaintext(string $plaintext): self
    {
        $self = clone $this;
        $self['plaintext'] = $plaintext;

        return $self;
    }

    /**
     * The scope of the token, read or write.
     */
    public function withScope(string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }
}
