<?php

declare(strict_types=1);

namespace Telnyx\WireguardPeers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type NetappsWireguardPeerShape from \Telnyx\WireguardPeers\NetappsWireguardPeer
 *
 * @phpstan-type WireguardPeerUpdateResponseShape = array{
 *   data?: null|NetappsWireguardPeer|NetappsWireguardPeerShape
 * }
 */
final class WireguardPeerUpdateResponse implements BaseModel
{
    /** @use SdkModel<WireguardPeerUpdateResponseShape> */
    use SdkModel;

    #[Optional]
    public ?NetappsWireguardPeer $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param NetappsWireguardPeer|NetappsWireguardPeerShape|null $data
     */
    public static function with(NetappsWireguardPeer|array|null $data = null): self
    {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * @param NetappsWireguardPeer|NetappsWireguardPeerShape $data
     */
    public function withData(NetappsWireguardPeer|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
