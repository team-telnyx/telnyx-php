<?php

declare(strict_types=1);

namespace Telnyx\DNSServers;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DNSForwardZoneShape = array{
 *   forwarders: list<string>, zone: string
 * }
 */
final class DNSForwardZone implements BaseModel
{
    /** @use SdkModel<DNSForwardZoneShape> */
    use SdkModel;

    /**
     * One to three IPv4 resolvers reachable through the Network. Public addresses are not allowed.
     *
     * @var list<string> $forwarders
     */
    #[Required(list: 'string')]
    public array $forwarders;

    /**
     * The domain to forward, normalized to lowercase without a trailing dot.
     */
    #[Required]
    public string $zone;

    /**
     * `new DNSForwardZone()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DNSForwardZone::with(forwarders: ..., zone: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DNSForwardZone)->withForwarders(...)->withZone(...)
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
     * @param list<string> $forwarders
     */
    public static function with(array $forwarders, string $zone): self
    {
        $self = new self;

        $self['forwarders'] = $forwarders;
        $self['zone'] = $zone;

        return $self;
    }

    /**
     * One to three IPv4 resolvers reachable through the Network. Public addresses are not allowed.
     *
     * @param list<string> $forwarders
     */
    public function withForwarders(array $forwarders): self
    {
        $self = clone $this;
        $self['forwarders'] = $forwarders;

        return $self;
    }

    /**
     * The domain to forward, normalized to lowercase without a trailing dot.
     */
    public function withZone(string $zone): self
    {
        $self = clone $this;
        $self['zone'] = $zone;

        return $self;
    }
}
