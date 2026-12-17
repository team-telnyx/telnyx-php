<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\Actions;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings\CallerIDNameLookupTier;
use Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings\Emergency;
use Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings\InboundCallScreening;
use Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings\UsagePaymentMethod;
use Telnyx\PhoneNumbers\Voice\CallForwarding;
use Telnyx\PhoneNumbers\Voice\CallRecording;
use Telnyx\PhoneNumbers\Voice\MediaFeatures;
use Telnyx\PhoneNumbers\Voice\NumbersCnamListing;

/**
 * @phpstan-import-type CallForwardingShape from \Telnyx\PhoneNumbers\Voice\CallForwarding
 * @phpstan-import-type CallRecordingShape from \Telnyx\PhoneNumbers\Voice\CallRecording
 * @phpstan-import-type NumbersCnamListingShape from \Telnyx\PhoneNumbers\Voice\NumbersCnamListing
 * @phpstan-import-type EmergencyShape from \Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings\Emergency
 * @phpstan-import-type MediaFeaturesShape from \Telnyx\PhoneNumbers\Voice\MediaFeatures
 *
 * @phpstan-type NumbersPhoneNumberWithVoiceSettingsShape = array{
 *   id?: string|null,
 *   callForwarding?: null|CallForwarding|CallForwardingShape,
 *   callRecording?: null|CallRecording|CallRecordingShape,
 *   callerIDNameEnabled?: bool|null,
 *   callerIDNameLookupTier?: null|CallerIDNameLookupTier|value-of<CallerIDNameLookupTier>,
 *   cnamListing?: null|NumbersCnamListing|NumbersCnamListingShape,
 *   connectionID?: string|null,
 *   customerReference?: string|null,
 *   emergency?: null|Emergency|EmergencyShape,
 *   inboundCallScreening?: null|InboundCallScreening|value-of<InboundCallScreening>,
 *   mediaFeatures?: null|MediaFeatures|MediaFeaturesShape,
 *   phoneNumber?: string|null,
 *   recordType?: string|null,
 *   techPrefixEnabled?: bool|null,
 *   translatedNumber?: string|null,
 *   usagePaymentMethod?: null|UsagePaymentMethod|value-of<UsagePaymentMethod>,
 * }
 */
final class NumbersPhoneNumberWithVoiceSettings implements BaseModel
{
    /** @use SdkModel<NumbersPhoneNumberWithVoiceSettingsShape> */
    use SdkModel;

    /**
     * Identifies the type of resource.
     */
    #[Optional]
    public ?string $id;

    /**
     * The call forwarding settings for a phone number.
     */
    #[Optional('call_forwarding')]
    public ?CallForwarding $callForwarding;

    /**
     * The call recording settings for a phone number.
     */
    #[Optional('call_recording')]
    public ?CallRecording $callRecording;

    /**
     * Enables inbound caller name lookup for calls to this phone number. Turning lookup off retains the saved lookup tier.
     */
    #[Optional('caller_id_name_enabled')]
    public ?bool $callerIDNameEnabled;

    /**
     * The inbound caller name lookup tier. The initial tier is `standard`. This setting applies when `caller_id_name_enabled` is true. The field may be omitted when tier selection is unavailable.
     *
     * @var value-of<CallerIDNameLookupTier>|null $callerIDNameLookupTier
     */
    #[Optional('caller_id_name_lookup_tier', enum: CallerIDNameLookupTier::class)]
    public ?string $callerIDNameLookupTier;

    /**
     * The CNAM listing settings for a phone number. See the [Caller ID & CNAM guide](https://developers.telnyx.com/docs/numbers/phone-numbers/caller-id-cnam) for setup steps and coverage details.
     */
    #[Optional('cnam_listing')]
    public ?NumbersCnamListing $cnamListing;

    /**
     * Identifies the connection associated with this phone number.
     */
    #[Optional('connection_id')]
    public ?string $connectionID;

    /**
     * A customer reference string for customer look ups.
     */
    #[Optional('customer_reference')]
    public ?string $customerReference;

    /**
     * The emergency services settings for a phone number.
     */
    #[Optional]
    public ?Emergency $emergency;

    /**
     * The inbound_call_screening setting is a phone number configuration option variable that allows users to configure their settings to block or flag fraudulent calls. It can be set to disabled, reject_calls, or flag_calls. This feature has an additional per-number monthly cost associated with it.
     *
     * @var value-of<InboundCallScreening>|null $inboundCallScreening
     */
    #[Optional('inbound_call_screening', enum: InboundCallScreening::class)]
    public ?string $inboundCallScreening;

    /**
     * The media features settings for a phone number.
     */
    #[Optional('media_features')]
    public ?MediaFeatures $mediaFeatures;

    /**
     * The phone number in +E164 format.
     */
    #[Optional('phone_number')]
    public ?string $phoneNumber;

    /**
     * Identifies the type of the resource.
     */
    #[Optional('record_type')]
    public ?string $recordType;

    /**
     * Controls whether a tech prefix is enabled for this phone number.
     */
    #[Optional('tech_prefix_enabled')]
    public ?bool $techPrefixEnabled;

    /**
     * This field allows you to rewrite the destination number of an inbound call before the call is routed to you. The value of this field may be any alphanumeric value, and the value will replace the number originally dialed.
     */
    #[Optional('translated_number')]
    public ?string $translatedNumber;

    /**
     * Controls whether a number is billed per minute or uses your concurrent channels.
     *
     * @var value-of<UsagePaymentMethod>|null $usagePaymentMethod
     */
    #[Optional('usage_payment_method', enum: UsagePaymentMethod::class)]
    public ?string $usagePaymentMethod;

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
     * @param CallerIDNameLookupTier|value-of<CallerIDNameLookupTier>|null $callerIDNameLookupTier
     * @param NumbersCnamListing|NumbersCnamListingShape|null $cnamListing
     * @param Emergency|EmergencyShape|null $emergency
     * @param InboundCallScreening|value-of<InboundCallScreening>|null $inboundCallScreening
     * @param MediaFeatures|MediaFeaturesShape|null $mediaFeatures
     * @param UsagePaymentMethod|value-of<UsagePaymentMethod>|null $usagePaymentMethod
     */
    public static function with(
        ?string $id = null,
        CallForwarding|array|null $callForwarding = null,
        CallRecording|array|null $callRecording = null,
        ?bool $callerIDNameEnabled = null,
        CallerIDNameLookupTier|string|null $callerIDNameLookupTier = null,
        NumbersCnamListing|array|null $cnamListing = null,
        ?string $connectionID = null,
        ?string $customerReference = null,
        Emergency|array|null $emergency = null,
        InboundCallScreening|string|null $inboundCallScreening = null,
        MediaFeatures|array|null $mediaFeatures = null,
        ?string $phoneNumber = null,
        ?string $recordType = null,
        ?bool $techPrefixEnabled = null,
        ?string $translatedNumber = null,
        UsagePaymentMethod|string|null $usagePaymentMethod = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $callForwarding && $self['callForwarding'] = $callForwarding;
        null !== $callRecording && $self['callRecording'] = $callRecording;
        null !== $callerIDNameEnabled && $self['callerIDNameEnabled'] = $callerIDNameEnabled;
        null !== $callerIDNameLookupTier && $self['callerIDNameLookupTier'] = $callerIDNameLookupTier;
        null !== $cnamListing && $self['cnamListing'] = $cnamListing;
        null !== $connectionID && $self['connectionID'] = $connectionID;
        null !== $customerReference && $self['customerReference'] = $customerReference;
        null !== $emergency && $self['emergency'] = $emergency;
        null !== $inboundCallScreening && $self['inboundCallScreening'] = $inboundCallScreening;
        null !== $mediaFeatures && $self['mediaFeatures'] = $mediaFeatures;
        null !== $phoneNumber && $self['phoneNumber'] = $phoneNumber;
        null !== $recordType && $self['recordType'] = $recordType;
        null !== $techPrefixEnabled && $self['techPrefixEnabled'] = $techPrefixEnabled;
        null !== $translatedNumber && $self['translatedNumber'] = $translatedNumber;
        null !== $usagePaymentMethod && $self['usagePaymentMethod'] = $usagePaymentMethod;

        return $self;
    }

    /**
     * Identifies the type of resource.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The call forwarding settings for a phone number.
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
     * The call recording settings for a phone number.
     *
     * @param CallRecording|CallRecordingShape $callRecording
     */
    public function withCallRecording(CallRecording|array $callRecording): self
    {
        $self = clone $this;
        $self['callRecording'] = $callRecording;

        return $self;
    }

    /**
     * Enables inbound caller name lookup for calls to this phone number. Turning lookup off retains the saved lookup tier.
     */
    public function withCallerIDNameEnabled(bool $callerIDNameEnabled): self
    {
        $self = clone $this;
        $self['callerIDNameEnabled'] = $callerIDNameEnabled;

        return $self;
    }

    /**
     * The inbound caller name lookup tier. The initial tier is `standard`. This setting applies when `caller_id_name_enabled` is true. The field may be omitted when tier selection is unavailable.
     *
     * @param CallerIDNameLookupTier|value-of<CallerIDNameLookupTier> $callerIDNameLookupTier
     */
    public function withCallerIDNameLookupTier(
        CallerIDNameLookupTier|string $callerIDNameLookupTier
    ): self {
        $self = clone $this;
        $self['callerIDNameLookupTier'] = $callerIDNameLookupTier;

        return $self;
    }

    /**
     * The CNAM listing settings for a phone number. See the [Caller ID & CNAM guide](https://developers.telnyx.com/docs/numbers/phone-numbers/caller-id-cnam) for setup steps and coverage details.
     *
     * @param NumbersCnamListing|NumbersCnamListingShape $cnamListing
     */
    public function withCnamListing(NumbersCnamListing|array $cnamListing): self
    {
        $self = clone $this;
        $self['cnamListing'] = $cnamListing;

        return $self;
    }

    /**
     * Identifies the connection associated with this phone number.
     */
    public function withConnectionID(string $connectionID): self
    {
        $self = clone $this;
        $self['connectionID'] = $connectionID;

        return $self;
    }

    /**
     * A customer reference string for customer look ups.
     */
    public function withCustomerReference(string $customerReference): self
    {
        $self = clone $this;
        $self['customerReference'] = $customerReference;

        return $self;
    }

    /**
     * The emergency services settings for a phone number.
     *
     * @param Emergency|EmergencyShape $emergency
     */
    public function withEmergency(Emergency|array $emergency): self
    {
        $self = clone $this;
        $self['emergency'] = $emergency;

        return $self;
    }

    /**
     * The inbound_call_screening setting is a phone number configuration option variable that allows users to configure their settings to block or flag fraudulent calls. It can be set to disabled, reject_calls, or flag_calls. This feature has an additional per-number monthly cost associated with it.
     *
     * @param InboundCallScreening|value-of<InboundCallScreening> $inboundCallScreening
     */
    public function withInboundCallScreening(
        InboundCallScreening|string $inboundCallScreening
    ): self {
        $self = clone $this;
        $self['inboundCallScreening'] = $inboundCallScreening;

        return $self;
    }

    /**
     * The media features settings for a phone number.
     *
     * @param MediaFeatures|MediaFeaturesShape $mediaFeatures
     */
    public function withMediaFeatures(MediaFeatures|array $mediaFeatures): self
    {
        $self = clone $this;
        $self['mediaFeatures'] = $mediaFeatures;

        return $self;
    }

    /**
     * The phone number in +E164 format.
     */
    public function withPhoneNumber(string $phoneNumber): self
    {
        $self = clone $this;
        $self['phoneNumber'] = $phoneNumber;

        return $self;
    }

    /**
     * Identifies the type of the resource.
     */
    public function withRecordType(string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * Controls whether a tech prefix is enabled for this phone number.
     */
    public function withTechPrefixEnabled(bool $techPrefixEnabled): self
    {
        $self = clone $this;
        $self['techPrefixEnabled'] = $techPrefixEnabled;

        return $self;
    }

    /**
     * This field allows you to rewrite the destination number of an inbound call before the call is routed to you. The value of this field may be any alphanumeric value, and the value will replace the number originally dialed.
     */
    public function withTranslatedNumber(string $translatedNumber): self
    {
        $self = clone $this;
        $self['translatedNumber'] = $translatedNumber;

        return $self;
    }

    /**
     * Controls whether a number is billed per minute or uses your concurrent channels.
     *
     * @param UsagePaymentMethod|value-of<UsagePaymentMethod> $usagePaymentMethod
     */
    public function withUsagePaymentMethod(
        UsagePaymentMethod|string $usagePaymentMethod
    ): self {
        $self = clone $this;
        $self['usagePaymentMethod'] = $usagePaymentMethod;

        return $self;
    }
}
