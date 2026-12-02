<?php

declare(strict_types=1);

namespace Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CallForwarding\ForwardingType;

/**
 * The call forwarding settings for this mobile phone number. Call forwarding is the same feature as on SIP trunking phone numbers.
 *
 * @phpstan-type CallForwardingShape = array{
 *   callForwardingEnabled?: bool|null,
 *   forwardingType?: null|ForwardingType|value-of<ForwardingType>,
 *   forwardsTo?: string|null,
 * }
 */
final class CallForwarding implements BaseModel
{
    /** @use SdkModel<CallForwardingShape> */
    use SdkModel;

    /**
     * Indicates whether call forwarding is enabled for this number. Call forwarding takes effect when forwards_to and forwarding_type are set.
     */
    #[Optional('call_forwarding_enabled')]
    public ?bool $callForwardingEnabled;

    /**
     * Call forwarding type. 'forwards_to' must be set for this to have an effect.
     *
     * @var value-of<ForwardingType>|null $forwardingType
     */
    #[Optional('forwarding_type', enum: ForwardingType::class, nullable: true)]
    public ?string $forwardingType;

    /**
     * The phone number to which inbound calls to this number are forwarded. Inbound calls will not be forwarded if this field is left blank. If set, must be a +E.164-formatted phone number.
     */
    #[Optional('forwards_to', nullable: true)]
    public ?string $forwardsTo;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Omitted|ForwardingType|value-of<ForwardingType>|null $forwardingType
     */
    public static function with(
        Omitted|ForwardingType|string|null $forwardingType = Omitted::VALUE,
        string|Omitted|null $forwardsTo = Omitted::VALUE,
        ?bool $callForwardingEnabled = null,
    ): self {
        $self = new self;

        null !== $callForwardingEnabled && $self['callForwardingEnabled'] = $callForwardingEnabled;
        Omitted::VALUE !== $forwardingType && $self['forwardingType'] = $forwardingType;
        Omitted::VALUE !== $forwardsTo && $self['forwardsTo'] = $forwardsTo;

        return $self;
    }

    /**
     * Indicates whether call forwarding is enabled for this number. Call forwarding takes effect when forwards_to and forwarding_type are set.
     */
    public function withCallForwardingEnabled(bool $callForwardingEnabled): self
    {
        $self = clone $this;
        $self['callForwardingEnabled'] = $callForwardingEnabled;

        return $self;
    }

    /**
     * Call forwarding type. 'forwards_to' must be set for this to have an effect.
     *
     * @param ForwardingType|value-of<ForwardingType>|null $forwardingType
     */
    public function withForwardingType(
        ForwardingType|string|null $forwardingType
    ): self {
        $self = clone $this;
        $self['forwardingType'] = $forwardingType;

        return $self;
    }

    /**
     * The phone number to which inbound calls to this number are forwarded. Inbound calls will not be forwarded if this field is left blank. If set, must be a +E.164-formatted phone number.
     */
    public function withForwardsTo(?string $forwardsTo): self
    {
        $self = clone $this;
        $self['forwardsTo'] = $forwardsTo;

        return $self;
    }
}
