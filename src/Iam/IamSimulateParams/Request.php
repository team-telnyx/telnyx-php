<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamSimulateParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\Iam\IamSimulateParams\Request\AuthMethod;

/**
 * @phpstan-type RequestShape = array{
 *   action: string, authMethod: AuthMethod|value-of<AuthMethod>, ip?: string|null
 * }
 */
final class Request implements BaseModel
{
    /** @use SdkModel<RequestShape> */
    use SdkModel;

    /**
     * An exact action ID from the catalog. A wildcard is refused.
     */
    #[Required]
    public string $action;

    /**
     * Authentication method of the hypothetical request. Actual API-key scopes are not evaluated.
     *
     * @var value-of<AuthMethod> $authMethod
     */
    #[Required('auth_method', enum: AuthMethod::class)]
    public string $authMethod;

    /**
     * The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     */
    #[Optional(nullable: true)]
    public ?string $ip;

    /**
     * `new Request()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Request::with(action: ..., authMethod: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Request)->withAction(...)->withAuthMethod(...)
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
     * @param AuthMethod|value-of<AuthMethod> $authMethod
     */
    public static function with(
        string $action,
        AuthMethod|string $authMethod,
        string|Omitted|null $ip = Omitted::VALUE,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['authMethod'] = $authMethod;

        Omitted::VALUE !== $ip && $self['ip'] = $ip;

        return $self;
    }

    /**
     * An exact action ID from the catalog. A wildcard is refused.
     */
    public function withAction(string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * Authentication method of the hypothetical request. Actual API-key scopes are not evaluated.
     *
     * @param AuthMethod|value-of<AuthMethod> $authMethod
     */
    public function withAuthMethod(AuthMethod|string $authMethod): self
    {
        $self = clone $this;
        $self['authMethod'] = $authMethod;

        return $self;
    }

    /**
     * The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     */
    public function withIP(?string $ip): self
    {
        $self = clone $this;
        $self['ip'] = $ip;

        return $self;
    }
}
