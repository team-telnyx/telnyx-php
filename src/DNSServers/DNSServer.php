<?php

declare(strict_types=1);

namespace Telnyx\DNSServers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\DNSServers\DNSServer\RecordType;
use Telnyx\DNSServers\DNSServer\Status;

/**
 * @phpstan-import-type DNSForwardZoneShape from \Telnyx\DNSServers\DNSForwardZone
 *
 * @phpstan-type DNSServerShape = array{
 *   id?: string|null,
 *   address?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   forwardZones?: list<DNSForwardZone|DNSForwardZoneShape>|null,
 *   forwarders?: list<string>|null,
 *   name?: string|null,
 *   networkID?: string|null,
 *   recordType?: null|RecordType|value-of<RecordType>,
 *   regionCode?: string|null,
 *   status?: null|Status|value-of<Status>,
 *   updatedAt?: \DateTimeInterface|null,
 *   zones?: list<string>|null,
 * }
 */
final class DNSServer implements BaseModel
{
    /** @use SdkModel<DNSServerShape> */
    use SdkModel;

    /**
     * The ID of the DNS server.
     */
    #[Optional]
    public ?string $id;

    /**
     * The IPv4 address that hosts on the Network query. Assigned at creation and unchanged for the lifetime of the server.
     */
    #[Optional]
    public ?string $address;

    /**
     * The ISO 8601 timestamp when the DNS server was created.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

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
     * The ID of the Network that owns the DNS server.
     */
    #[Optional('network_id')]
    public ?string $networkID;

    /**
     * The resource type.
     *
     * @var value-of<RecordType>|null $recordType
     */
    #[Optional('record_type', enum: RecordType::class)]
    public ?string $recordType;

    /**
     * The region in which to create the DNS server. The region must support DNS servers and be available to the account.
     */
    #[Optional('region_code')]
    public ?string $regionCode;

    /**
     * `provisioning`: deployment is queued or running. `provisioned`: the server serves the current configuration. `failed`: deployment failed. `deleting`: removal is queued or running. If deployment fails, send `PATCH /dns_servers/{id}` with `{}` to retry.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * The ISO 8601 timestamp when the DNS server was last updated.
     */
    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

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
     * @param RecordType|value-of<RecordType>|null $recordType
     * @param Status|value-of<Status>|null $status
     * @param list<string>|null $zones
     */
    public static function with(
        ?string $id = null,
        ?string $address = null,
        ?\DateTimeInterface $createdAt = null,
        ?array $forwardZones = null,
        ?array $forwarders = null,
        ?string $name = null,
        ?string $networkID = null,
        RecordType|string|null $recordType = null,
        ?string $regionCode = null,
        Status|string|null $status = null,
        ?\DateTimeInterface $updatedAt = null,
        ?array $zones = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $address && $self['address'] = $address;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $forwardZones && $self['forwardZones'] = $forwardZones;
        null !== $forwarders && $self['forwarders'] = $forwarders;
        null !== $name && $self['name'] = $name;
        null !== $networkID && $self['networkID'] = $networkID;
        null !== $recordType && $self['recordType'] = $recordType;
        null !== $regionCode && $self['regionCode'] = $regionCode;
        null !== $status && $self['status'] = $status;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        null !== $zones && $self['zones'] = $zones;

        return $self;
    }

    /**
     * The ID of the DNS server.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The IPv4 address that hosts on the Network query. Assigned at creation and unchanged for the lifetime of the server.
     */
    public function withAddress(string $address): self
    {
        $self = clone $this;
        $self['address'] = $address;

        return $self;
    }

    /**
     * The ISO 8601 timestamp when the DNS server was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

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
     * The ID of the Network that owns the DNS server.
     */
    public function withNetworkID(string $networkID): self
    {
        $self = clone $this;
        $self['networkID'] = $networkID;

        return $self;
    }

    /**
     * The resource type.
     *
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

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
     * `provisioning`: deployment is queued or running. `provisioned`: the server serves the current configuration. `failed`: deployment failed. `deleting`: removal is queued or running. If deployment fails, send `PATCH /dns_servers/{id}` with `{}` to retry.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The ISO 8601 timestamp when the DNS server was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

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
