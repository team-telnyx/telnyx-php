<?php

declare(strict_types=1);

namespace Telnyx\Networks\DefaultGateway;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DefaultGatewayShape from \Telnyx\Networks\DefaultGateway\DefaultGateway
 *
 * @phpstan-type DefaultGatewayDeleteResponseShape = array{
 *   data?: null|DefaultGateway|DefaultGatewayShape
 * }
 */
final class DefaultGatewayDeleteResponse implements BaseModel
{
    /** @use SdkModel<DefaultGatewayDeleteResponseShape> */
    use SdkModel;

    #[Optional]
    public ?DefaultGateway $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param DefaultGateway|DefaultGatewayShape|null $data
     */
    public static function with(DefaultGateway|array|null $data = null): self
    {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * @param DefaultGateway|DefaultGatewayShape $data
     */
    public function withData(DefaultGateway|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
