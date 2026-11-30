<?php

declare(strict_types=1);

namespace Telnyx\DNSServers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Updates the name, zones, forwarders, or forward zones and queues deployment. Each supplied list replaces the stored list. Send an empty object `{}` to retry a failed deployment with the stored configuration. Updates require status `provisioned` or `failed`. The Network and region cannot change.
 *
 * @see Telnyx\Services\DNSServersService::update()
 *
 * @phpstan-import-type DNSForwardZoneShape from \Telnyx\DNSServers\DNSForwardZone
 *
 * @phpstan-type DNSServerUpdateParamsShape = array{
 *   forwardZones?: list<DNSForwardZone|DNSForwardZoneShape>|null,
 *   forwarders?: list<string>|null,
 *   name?: string|null,
 *   zones?: list<string>|null,
 * }
 */
final class DNSServerUpdateParams implements BaseModel
{
    /** @use SdkModel<DNSServerUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Zones whose queries go to resolvers on the Network. These zones cannot overlap each other, served zones, or `private.telnyxcompute.com`. Zones and forward zones together can contain at most 19 names. Forward-zone resolvers must accept DNS over TCP port 53.
     *
     * @var list<DNSForwardZone>|null $forwardZones
     */
    #[Optional('forward_zones', list: DNSForwardZone::class)]
    public ?array $forwardZones;

    /**
     * Up to three IPv4 resolvers reachable through the Network for names outside the served and forwarded zones. An omitted or empty list uses public upstream resolvers instead. Loopback, unspecified, multicast, link-local, and DNS server addresses in `172.27.240.0/21` are not allowed.
     *
     * @var list<string>|null $forwarders
     */
    #[Optional(list: 'string')]
    public ?array $forwarders;

    /**
     * A name for the DNS server. The name cannot contain only whitespace.
     */
    #[Optional]
    public ?string $name;

    /**
     * Additional zones besides `private.telnyxcompute.com`, which every server serves. Names are lowercased without a trailing dot. Zones cannot repeat, nest, or overlap the built-in zone or a forward zone. Zones and forward zones together can contain at most 19 names.
     *
     * @var list<string>|null $zones
     */
    #[Optional(list: 'string')]
    public ?array $zones;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<DNSForwardZone|DNSForwardZoneShape>|null $forwardZones
     * @param list<string>|null $forwarders
     * @param list<string>|null $zones
     */
    public static function with(
        ?array $forwardZones = null,
        ?array $forwarders = null,
        ?string $name = null,
        ?array $zones = null,
    ): self {
        $self = new self;

        null !== $forwardZones && $self['forwardZones'] = $forwardZones;
        null !== $forwarders && $self['forwarders'] = $forwarders;
        null !== $name && $self['name'] = $name;
        null !== $zones && $self['zones'] = $zones;

        return $self;
    }

    /**
     * Zones whose queries go to resolvers on the Network. These zones cannot overlap each other, served zones, or `private.telnyxcompute.com`. Zones and forward zones together can contain at most 19 names. Forward-zone resolvers must accept DNS over TCP port 53.
     *
     * @param list<DNSForwardZone|DNSForwardZoneShape> $forwardZones
     */
    public function withForwardZones(array $forwardZones): self
    {
        $self = clone $this;
        $self['forwardZones'] = $forwardZones;

        return $self;
    }

    /**
     * Up to three IPv4 resolvers reachable through the Network for names outside the served and forwarded zones. An omitted or empty list uses public upstream resolvers instead. Loopback, unspecified, multicast, link-local, and DNS server addresses in `172.27.240.0/21` are not allowed.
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
     * A name for the DNS server. The name cannot contain only whitespace.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Additional zones besides `private.telnyxcompute.com`, which every server serves. Names are lowercased without a trailing dot. Zones cannot repeat, nest, or overlap the built-in zone or a forward zone. Zones and forward zones together can contain at most 19 names.
     *
     * @param list<string> $zones
     */
    public function withZones(array $zones): self
    {
        $self = clone $this;
        $self['zones'] = $zones;

        return $self;
    }
}
