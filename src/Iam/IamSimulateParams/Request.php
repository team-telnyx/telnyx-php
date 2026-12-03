<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamSimulateParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-type RequestShape = array{action: string, ip?: string|null}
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
     * The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     */
    #[Optional(nullable: true)]
    public ?string $ip;

    /**
     * `new Request()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Request::with(action: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Request)->withAction(...)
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
        string $action,
        string|Omitted|null $ip = Omitted::VALUE
    ): self {
        $self = new self;

        $self['action'] = $action;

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
     * The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     */
    public function withIP(?string $ip): self
    {
        $self = clone $this;
        $self['ip'] = $ip;

        return $self;
    }
}
