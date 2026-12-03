<?php

declare(strict_types=1);

namespace Telnyx\MobilePhoneNumbers;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CallForwarding;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CallRecording;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CnamListing;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\Inbound;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\InboundCallScreening;
use Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\Outbound;

/**
 * Update the settings of a specific mobile phone number.
 *
 * @see Telnyx\Services\MobilePhoneNumbersService::update()
 *
 * @phpstan-import-type CallForwardingShape from \Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CallForwarding
 * @phpstan-import-type CallRecordingShape from \Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CallRecording
 * @phpstan-import-type CnamListingShape from \Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\CnamListing
 * @phpstan-import-type InboundShape from \Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\Inbound
 * @phpstan-import-type OutboundShape from \Telnyx\MobilePhoneNumbers\MobilePhoneNumberUpdateParams\Outbound
 *
 * @phpstan-type MobilePhoneNumberUpdateParamsShape = array{
 *   callForwarding?: null|CallForwarding|CallForwardingShape,
 *   callRecording?: null|CallRecording|CallRecordingShape,
 *   callerIDNameEnabled?: bool|null,
 *   cnamListing?: null|CnamListing|CnamListingShape,
 *   connectionID?: string|null,
 *   customerReference?: string|null,
 *   hdVoiceEnabled?: bool|null,
 *   inbound?: null|Inbound|InboundShape,
 *   inboundCallScreening?: null|InboundCallScreening|value-of<InboundCallScreening>,
 *   noiseSuppression?: bool|null,
 *   outbound?: null|Outbound|OutboundShape,
 *   tags?: list<string>|null,
 * }
 */
final class MobilePhoneNumberUpdateParams implements BaseModel
{
    /** @use SdkModel<MobilePhoneNumberUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The call forwarding settings for this mobile phone number. Call forwarding is the same feature as on SIP trunking phone numbers.
     */
    #[Optional('call_forwarding')]
    public ?CallForwarding $callForwarding;

    #[Optional('call_recording')]
    public ?CallRecording $callRecording;

    #[Optional('caller_id_name_enabled')]
    public ?bool $callerIDNameEnabled;

    #[Optional('cnam_listing')]
    public ?CnamListing $cnamListing;

    #[Optional('connection_id', nullable: true)]
    public ?string $connectionID;

    #[Optional('customer_reference', nullable: true)]
    public ?string $customerReference;

    /**
     * Enable or disable HD voice for the phone number.
     */
    #[Optional('hd_voice_enabled')]
    public ?bool $hdVoiceEnabled;

    #[Optional]
    public ?Inbound $inbound;

    /** @var value-of<InboundCallScreening>|null $inboundCallScreening */
    #[Optional('inbound_call_screening', enum: InboundCallScreening::class)]
    public ?string $inboundCallScreening;

    #[Optional('noise_suppression')]
    public ?bool $noiseSuppression;

    #[Optional]
    public ?Outbound $outbound;

    /** @var list<string>|null $tags */
    #[Optional(list: 'string')]
    public ?array $tags;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param CallForwarding|CallForwardingShape|null $callForwarding
     * @param CallRecording|CallRecordingShape|null $callRecording
     * @param CnamListing|CnamListingShape|null $cnamListing
     * @param Inbound|InboundShape|null $inbound
     * @param InboundCallScreening|value-of<InboundCallScreening>|null $inboundCallScreening
     * @param Outbound|OutboundShape|null $outbound
     * @param list<string>|null $tags
     */
    public static function with(
        string|Omitted|null $connectionID = Omitted::VALUE,
        string|Omitted|null $customerReference = Omitted::VALUE,
        CallForwarding|array|null $callForwarding = null,
        CallRecording|array|null $callRecording = null,
        ?bool $callerIDNameEnabled = null,
        CnamListing|array|null $cnamListing = null,
        ?bool $hdVoiceEnabled = null,
        Inbound|array|null $inbound = null,
        InboundCallScreening|string|null $inboundCallScreening = null,
        ?bool $noiseSuppression = null,
        Outbound|array|null $outbound = null,
        ?array $tags = null,
    ): self {
        $self = new self;

        null !== $callForwarding && $self['callForwarding'] = $callForwarding;
        null !== $callRecording && $self['callRecording'] = $callRecording;
        null !== $callerIDNameEnabled && $self['callerIDNameEnabled'] = $callerIDNameEnabled;
        null !== $cnamListing && $self['cnamListing'] = $cnamListing;
        Omitted::VALUE !== $connectionID && $self['connectionID'] = $connectionID;
        Omitted::VALUE !== $customerReference && $self['customerReference'] = $customerReference;
        null !== $hdVoiceEnabled && $self['hdVoiceEnabled'] = $hdVoiceEnabled;
        null !== $inbound && $self['inbound'] = $inbound;
        null !== $inboundCallScreening && $self['inboundCallScreening'] = $inboundCallScreening;
        null !== $noiseSuppression && $self['noiseSuppression'] = $noiseSuppression;
        null !== $outbound && $self['outbound'] = $outbound;
        null !== $tags && $self['tags'] = $tags;

        return $self;
    }

    /**
     * The call forwarding settings for this mobile phone number. Call forwarding is the same feature as on SIP trunking phone numbers.
     *
     * @param CallForwarding|CallForwardingShape $callForwarding
     */
    public function withCallForwarding(
        CallForwarding|array $callForwarding
    ): self {
        $self = clone $this;
        $self['callForwarding'] = $callForwarding;

        return $self;
    }

    /**
     * @param CallRecording|CallRecordingShape $callRecording
     */
    public function withCallRecording(CallRecording|array $callRecording): self
    {
        $self = clone $this;
        $self['callRecording'] = $callRecording;

        return $self;
    }

    public function withCallerIDNameEnabled(bool $callerIDNameEnabled): self
    {
        $self = clone $this;
        $self['callerIDNameEnabled'] = $callerIDNameEnabled;

        return $self;
    }

    /**
     * @param CnamListing|CnamListingShape $cnamListing
     */
    public function withCnamListing(CnamListing|array $cnamListing): self
    {
        $self = clone $this;
        $self['cnamListing'] = $cnamListing;

        return $self;
    }

    public function withConnectionID(?string $connectionID): self
    {
        $self = clone $this;
        $self['connectionID'] = $connectionID;

        return $self;
    }

    public function withCustomerReference(?string $customerReference): self
    {
        $self = clone $this;
        $self['customerReference'] = $customerReference;

        return $self;
    }

    /**
     * Enable or disable HD voice for the phone number.
     */
    public function withHDVoiceEnabled(bool $hdVoiceEnabled): self
    {
        $self = clone $this;
        $self['hdVoiceEnabled'] = $hdVoiceEnabled;

        return $self;
    }

    /**
     * @param Inbound|InboundShape $inbound
     */
    public function withInbound(Inbound|array $inbound): self
    {
        $self = clone $this;
        $self['inbound'] = $inbound;

        return $self;
    }

    /**
     * @param InboundCallScreening|value-of<InboundCallScreening> $inboundCallScreening
     */
    public function withInboundCallScreening(
        InboundCallScreening|string $inboundCallScreening
    ): self {
        $self = clone $this;
        $self['inboundCallScreening'] = $inboundCallScreening;

        return $self;
    }

    public function withNoiseSuppression(bool $noiseSuppression): self
    {
        $self = clone $this;
        $self['noiseSuppression'] = $noiseSuppression;

        return $self;
    }

    /**
     * @param Outbound|OutboundShape $outbound
     */
    public function withOutbound(Outbound|array $outbound): self
    {
        $self = clone $this;
        $self['outbound'] = $outbound;

        return $self;
    }

    /**
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }
}
