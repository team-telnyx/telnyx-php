<?php

declare(strict_types=1);

namespace Telnyx\DNSServers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Creates a DNS server on a Network and queues deployment. Every server serves `private.telnyxcompute.com` plus its additional zones. Names outside served and forwarded zones go to the configured forwarders, or to public resolvers when forwarders are empty. Poll the server until its status is `provisioned` before use.
 *
 * @see Telnyx\Services\DNSServersService::create()
 *
 * @phpstan-import-type DNSForwardZoneShape from \Telnyx\DNSServers\DNSForwardZone
 *
 * @phpstan-type DNSServerCreateParamsShape = array{
 *   name: string,
 *   networkID: string,
 *   regionCode: string,
 *   forwardZones?: list<DNSForwardZone|DNSForwardZoneShape>|null,
 *   forwarders?: list<string>|null,
 *   zones?: list<string>|null,
 * }
 */
final class DNSServerCreateParams implements BaseModel
{
    /** @use SdkModel<DNSServerCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * A name for the DNS server. The name cannot contain only whitespace.
     */
    #[Required]
    public string $name;

    /**
     * The ID of the Network that owns the DNS server.
     */
    #[Required('network_id')]
    public string $networkID;

    /**
     * The region in which to create the DNS server. The region must support DNS servers and be available to the account.
     */
    #[Required('region_code')]
    public string $regionCode;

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
     * Additional zones besides `private.telnyxcompute.com`, which every server serves. Names are lowercased without a trailing dot. Zones cannot repeat, nest, or overlap the built-in zone or a forward zone. Zones and forward zones together can contain at most 19 names.
     *
     * @var list<string>|null $zones
     */
    #[Optional(list: 'string')]
    public ?array $zones;

    /**
     * `new DNSServerCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DNSServerCreateParams::with(name: ..., networkID: ..., regionCode: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DNSServerCreateParams)
     *   ->withName(...)
     *   ->withNetworkID(...)
     *   ->withRegionCode(...)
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
     * @param list<DNSForwardZone|DNSForwardZoneShape>|null $forwardZones
     * @param list<string>|null $forwarders
     * @param list<string>|null $zones
     */
    public static function with(
        string $name,
        string $networkID,
        string $regionCode,
        ?array $forwardZones = null,
        ?array $forwarders = null,
        ?array $zones = null,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['networkID'] = $networkID;
        $self['regionCode'] = $regionCode;

        null !== $forwardZones && $self['forwardZones'] = $forwardZones;
        null !== $forwarders && $self['forwarders'] = $forwarders;
        null !== $zones && $self['zones'] = $zones;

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
     * The ID of the Network that owns the DNS server.
     */
    public function withNetworkID(string $networkID): self
    {
        $self = clone $this;
        $self['networkID'] = $networkID;

        return $self;
    }

    /**
     * The region in which to create the DNS server. The region must support DNS servers and be available to the account.
     */
    public function withRegionCode(string $regionCode): self
    {
        $self = clone $this;
        $self['regionCode'] = $regionCode;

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
