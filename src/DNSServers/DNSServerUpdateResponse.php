<?php

declare(strict_types=1);

namespace Telnyx\DNSServers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DNSServerShape from \Telnyx\DNSServers\DNSServer
 *
 * @phpstan-type DNSServerUpdateResponseShape = array{
 *   data?: null|DNSServer|DNSServerShape
 * }
 */
final class DNSServerUpdateResponse implements BaseModel
{
    /** @use SdkModel<DNSServerUpdateResponseShape> */
    use SdkModel;

    #[Optional]
    public ?DNSServer $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param DNSServer|DNSServerShape|null $data
     */
    public static function with(DNSServer|array|null $data = null): self
    {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * @param DNSServer|DNSServerShape $data
     */
    public function withData(DNSServer|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
