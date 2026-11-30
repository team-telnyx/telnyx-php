<?php

declare(strict_types=1);

namespace Telnyx\UacConnections;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\UacConnections\UacExternalSettings\SecureMedia;
use Telnyx\UacConnections\UacExternalSettings\Transport;

/**
 * External SIP peer settings used by Telnyx when registering to your PBX and routing outbound calls.
 *
 * @phpstan-type UacExternalSettingsShape = array{
 *   authUsername?: string|null,
 *   expirationSec?: int|null,
 *   fromUser?: string|null,
 *   outboundProxy?: string|null,
 *   password?: string|null,
 *   proxy?: string|null,
 *   secureMedia?: null|SecureMedia|value-of<SecureMedia>,
 *   transport?: null|Transport|value-of<Transport>,
 *   userAgent?: string|null,
 *   username?: string|null,
 * }
 */
final class UacExternalSettings implements BaseModel
{
    /** @use SdkModel<UacExternalSettingsShape> */
    use SdkModel;

    /**
     * The authentication username used in SIP digest authentication. If not set, the Username value will be used.
     */
    #[Optional('auth_username', nullable: true)]
    public ?string $authUsername;

    /**
     * The registration interval, in seconds, indicating how often the system refreshes the SIP registration with the external SIP peer.
     */
    #[Optional('expiration_sec', nullable: true)]
    public ?int $expirationSec;

    /**
     * The user portion of the SIP From header used in outbound requests. This controls the caller identity presented to the external SIP peer.
     */
    #[Optional('from_user', nullable: true)]
    public ?string $fromUser;

    /**
     * An optional SIP proxy used to route outbound requests before reaching the external SIP peer.
     */
    #[Optional('outbound_proxy', nullable: true)]
    public ?string $outboundProxy;

    /**
     * The SIP password used for digest authentication with the external SIP peer. For primary accounts created on or after September 8, 2026, this password is returned as `********`. The password is returned in full on create, and on update only when that update changed the password. Accounts created before September 8, 2026 are unaffected.
     */
    #[Optional]
    public ?string $password;

    /**
     * The SIP proxy address of the external SIP peer used for registrations and outbound call routing.
     */
    #[Optional]
    public ?string $proxy;

    /**
     * Controls media encryption for calls from Telnyx to the external PBX. auto follows the SIP transport: SRTP with TLS, plain RTP with UDP or TCP. always requires SRTP on any transport. never uses plain RTP on any transport, including TLS. This does not change SIP signaling transport or PBX-to-Telnyx media behavior. Omit on update to preserve the saved value; send auto to restore transport-based behavior. Null and values outside the enum are rejected.
     *
     * @var value-of<SecureMedia>|null $secureMedia
     */
    #[Optional('secure_media', enum: SecureMedia::class)]
    public ?string $secureMedia;

    /**
     * The transport protocol used for SIP signaling when communicating with the external SIP peer. One of UDP, TLS, or TCP.
     *
     * @var value-of<Transport>|null $transport
     */
    #[Optional(enum: Transport::class, nullable: true)]
    public ?string $transport;

    /**
     * Custom SIP User-Agent header value that Telnyx uses on outbound REGISTER and INVITE messages. Set to null to use Telnyx's default User-Agent.
     */
    #[Optional('user_agent', nullable: true)]
    public ?string $userAgent;

    /**
     * The SIP username used to authenticate with the external SIP peer for registrations and outbound calls. Must start with a letter or number and contain only letters, numbers, hyphens, and underscores.
     */
    #[Optional]
    public ?string $username;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Omitted|Transport|value-of<Transport>|null $transport
     * @param SecureMedia|value-of<SecureMedia>|null $secureMedia
     */
    public static function with(
        string|Omitted|null $authUsername = Omitted::VALUE,
        int|Omitted|null $expirationSec = Omitted::VALUE,
        string|Omitted|null $fromUser = Omitted::VALUE,
        string|Omitted|null $outboundProxy = Omitted::VALUE,
        Omitted|Transport|string|null $transport = Omitted::VALUE,
        string|Omitted|null $userAgent = Omitted::VALUE,
        ?string $password = null,
        ?string $proxy = null,
        SecureMedia|string|null $secureMedia = null,
        ?string $username = null,
    ): self {
        $self = new self;

        Omitted::VALUE !== $authUsername && $self['authUsername'] = $authUsername;
        Omitted::VALUE !== $expirationSec && $self['expirationSec'] = $expirationSec;
        Omitted::VALUE !== $fromUser && $self['fromUser'] = $fromUser;
        Omitted::VALUE !== $outboundProxy && $self['outboundProxy'] = $outboundProxy;
        null !== $password && $self['password'] = $password;
        null !== $proxy && $self['proxy'] = $proxy;
        null !== $secureMedia && $self['secureMedia'] = $secureMedia;
        Omitted::VALUE !== $transport && $self['transport'] = $transport;
        Omitted::VALUE !== $userAgent && $self['userAgent'] = $userAgent;
        null !== $username && $self['username'] = $username;

        return $self;
    }

    /**
     * The authentication username used in SIP digest authentication. If not set, the Username value will be used.
     */
    public function withAuthUsername(?string $authUsername): self
    {
        $self = clone $this;
        $self['authUsername'] = $authUsername;

        return $self;
    }

    /**
     * The registration interval, in seconds, indicating how often the system refreshes the SIP registration with the external SIP peer.
     */
    public function withExpirationSec(?int $expirationSec): self
    {
        $self = clone $this;
        $self['expirationSec'] = $expirationSec;

        return $self;
    }

    /**
     * The user portion of the SIP From header used in outbound requests. This controls the caller identity presented to the external SIP peer.
     */
    public function withFromUser(?string $fromUser): self
    {
        $self = clone $this;
        $self['fromUser'] = $fromUser;

        return $self;
    }

    /**
     * An optional SIP proxy used to route outbound requests before reaching the external SIP peer.
     */
    public function withOutboundProxy(?string $outboundProxy): self
    {
        $self = clone $this;
        $self['outboundProxy'] = $outboundProxy;

        return $self;
    }

    /**
     * The SIP password used for digest authentication with the external SIP peer. For primary accounts created on or after September 8, 2026, this password is returned as `********`. The password is returned in full on create, and on update only when that update changed the password. Accounts created before September 8, 2026 are unaffected.
     */
    public function withPassword(string $password): self
    {
        $self = clone $this;
        $self['password'] = $password;

        return $self;
    }

    /**
     * The SIP proxy address of the external SIP peer used for registrations and outbound call routing.
     */
    public function withProxy(string $proxy): self
    {
        $self = clone $this;
        $self['proxy'] = $proxy;

        return $self;
    }

    /**
     * Controls media encryption for calls from Telnyx to the external PBX. auto follows the SIP transport: SRTP with TLS, plain RTP with UDP or TCP. always requires SRTP on any transport. never uses plain RTP on any transport, including TLS. This does not change SIP signaling transport or PBX-to-Telnyx media behavior. Omit on update to preserve the saved value; send auto to restore transport-based behavior. Null and values outside the enum are rejected.
     *
     * @param SecureMedia|value-of<SecureMedia> $secureMedia
     */
    public function withSecureMedia(SecureMedia|string $secureMedia): self
    {
        $self = clone $this;
        $self['secureMedia'] = $secureMedia;

        return $self;
    }

    /**
     * The transport protocol used for SIP signaling when communicating with the external SIP peer. One of UDP, TLS, or TCP.
     *
     * @param Transport|value-of<Transport>|null $transport
     */
    public function withTransport(Transport|string|null $transport): self
    {
        $self = clone $this;
        $self['transport'] = $transport;

        return $self;
    }

    /**
     * Custom SIP User-Agent header value that Telnyx uses on outbound REGISTER and INVITE messages. Set to null to use Telnyx's default User-Agent.
     */
    public function withUserAgent(?string $userAgent): self
    {
        $self = clone $this;
        $self['userAgent'] = $userAgent;

        return $self;
    }

    /**
     * The SIP username used to authenticate with the external SIP peer for registrations and outbound calls. Must start with a letter or number and contain only letters, numbers, hyphens, and underscores.
     */
    public function withUsername(string $username): self
    {
        $self = clone $this;
        $self['username'] = $username;

        return $self;
    }
}
