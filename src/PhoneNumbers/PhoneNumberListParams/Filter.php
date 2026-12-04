<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\PhoneNumberListParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\AllNumbers;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\CountryISOAlpha2;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\EmergencyStatus;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\EmergencyStatus\EmergencyStatusValue;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\EmergencyStatus\Operators;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\HasBundle;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\InboundCallInterceptionEnabled;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\MobileVoiceEnabled;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\NoConnectionOrForwardOnly;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\NumberType;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\OutboundCallInterceptionEnabled;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\Source;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\Status;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\TollFree;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\VoiceConnectionName;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\VoiceUsagePaymentMethod;
use Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\WithoutTags;

/**
 * Consolidated filter parameter (deepObject style). Originally: filter[tag], filter[phone_number], filter[status], filter[country_iso_alpha2], filter[connection_id], filter[voice.connection_name], filter[voice.usage_payment_method], filter[billing_group_id], filter[emergency_address_id], filter[customer_reference], filter[number_type], filter[source].
 *
 * @phpstan-import-type CountryISOAlpha2Variants from \Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\CountryISOAlpha2
 * @phpstan-import-type EmergencyStatusVariants from \Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\EmergencyStatus
 * @phpstan-import-type CountryISOAlpha2Shape from \Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\CountryISOAlpha2
 * @phpstan-import-type EmergencyStatusShape from \Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\EmergencyStatus
 * @phpstan-import-type NumberTypeShape from \Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\NumberType
 * @phpstan-import-type VoiceConnectionNameShape from \Telnyx\PhoneNumbers\PhoneNumberListParams\Filter\VoiceConnectionName
 *
 * @phpstan-type FilterShape = array{
 *   allNumbers?: null|AllNumbers|value-of<AllNumbers>,
 *   billingGroupID?: string|null,
 *   bundleID?: string|null,
 *   connectionID?: string|null,
 *   countryISOAlpha2?: CountryISOAlpha2Shape|null,
 *   customerReference?: string|null,
 *   emergencyAddressID?: string|null,
 *   emergencyStatus?: EmergencyStatusShape|null,
 *   hasBundle?: null|HasBundle|value-of<HasBundle>,
 *   inboundCallInterceptionEnabled?: null|InboundCallInterceptionEnabled|value-of<InboundCallInterceptionEnabled>,
 *   inboundInterceptionAppID?: string|null,
 *   inboundInterceptionAppName?: string|null,
 *   mobileVoiceEnabled?: null|MobileVoiceEnabled|value-of<MobileVoiceEnabled>,
 *   noConnectionOrForwardOnly?: null|NoConnectionOrForwardOnly|value-of<NoConnectionOrForwardOnly>,
 *   numberType?: null|NumberType|NumberTypeShape,
 *   outboundCallInterceptionEnabled?: null|OutboundCallInterceptionEnabled|value-of<OutboundCallInterceptionEnabled>,
 *   outboundInterceptionAppID?: string|null,
 *   outboundInterceptionAppName?: string|null,
 *   phoneNumber?: string|null,
 *   source?: null|Source|value-of<Source>,
 *   status?: null|Status|value-of<Status>,
 *   tag?: string|null,
 *   tollFree?: null|TollFree|value-of<TollFree>,
 *   voiceConnectionName?: null|VoiceConnectionName|VoiceConnectionNameShape,
 *   voiceUsagePaymentMethod?: null|VoiceUsagePaymentMethod|value-of<VoiceUsagePaymentMethod>,
 *   withoutTags?: null|WithoutTags|value-of<WithoutTags>,
 * }
 */
final class Filter implements BaseModel
{
    /** @use SdkModel<FilterShape> */
    use SdkModel;

    /**
     * This parameter has no effect. It does not include deleted or ported-out numbers.
     *
     * @var value-of<AllNumbers>|null $allNumbers
     */
    #[Optional('all_numbers', enum: AllNumbers::class)]
    public ?string $allNumbers;

    /**
     * Filter by the billing_group_id associated with phone numbers. To filter to only phone numbers that have no billing group associated them, set the value of this filter to the string 'null'.
     */
    #[Optional('billing_group_id')]
    public ?string $billingGroupID;

    /**
     * Filter by the bundle the phone number is assigned to.
     */
    #[Optional('bundle_id')]
    public ?string $bundleID;

    /**
     * Filter by connection_id.
     */
    #[Optional('connection_id')]
    public ?string $connectionID;

    /**
     * Filter by phone number country ISO alpha-2 code. Can be a single value or an array of values.
     *
     * @var CountryISOAlpha2Variants|null $countryISOAlpha2
     */
    #[Optional('country_iso_alpha2', union: CountryISOAlpha2::class)]
    public string|array|null $countryISOAlpha2;

    /**
     * Filter numbers via the customer_reference set.
     */
    #[Optional('customer_reference')]
    public ?string $customerReference;

    /**
     * Filter by the emergency_address_id associated with phone numbers. To filter only phone numbers that have no emergency address associated with them, set the value of this filter to the string 'null'.
     */
    #[Optional('emergency_address_id')]
    public ?string $emergencyAddressID;

    /**
     * Filter by emergency status using a scalar value (filter[emergency_status]) or nested equality (filter[emergency_status][eq]).
     *
     * @var EmergencyStatusVariants|null $emergencyStatus
     */
    #[Optional('emergency_status', union: EmergencyStatus::class)]
    public Operators|string|null $emergencyStatus;

    /**
     * If "true", return only numbers assigned to a bundle. If "false", only numbers without a bundle.
     *
     * @var value-of<HasBundle>|null $hasBundle
     */
    #[Optional('has_bundle', enum: HasBundle::class)]
    public ?string $hasBundle;

    /**
     * If "true", return only numbers with inbound call interception configured. If "false", only numbers without.
     *
     * @var value-of<InboundCallInterceptionEnabled>|null $inboundCallInterceptionEnabled
     */
    #[Optional(
        'inbound.call_interception_enabled',
        enum: InboundCallInterceptionEnabled::class,
    )]
    public ?string $inboundCallInterceptionEnabled;

    /**
     * Filter by the ID of the inbound interception application.
     */
    #[Optional('inbound.interception_app_id')]
    public ?string $inboundInterceptionAppID;

    /**
     * Filter by the name of the inbound interception application.
     */
    #[Optional('inbound.interception_app_name')]
    public ?string $inboundInterceptionAppName;

    /**
     * If "true", return only numbers with mobile voice enabled.
     *
     * @var value-of<MobileVoiceEnabled>|null $mobileVoiceEnabled
     */
    #[Optional('mobile_voice_enabled', enum: MobileVoiceEnabled::class)]
    public ?string $mobileVoiceEnabled;

    /**
     * If "true", return only numbers with no connection set or a connection that only forwards. Cannot be used with connection filters.
     *
     * @var value-of<NoConnectionOrForwardOnly>|null $noConnectionOrForwardOnly
     */
    #[Optional(
        'no_connection_or_forward_only',
        enum: NoConnectionOrForwardOnly::class
    )]
    public ?string $noConnectionOrForwardOnly;

    /**
     * Filter phone numbers by phone number type.
     */
    #[Optional('number_type')]
    public ?NumberType $numberType;

    /**
     * If "true", return only numbers with outbound call interception configured. If "false", only numbers without.
     *
     * @var value-of<OutboundCallInterceptionEnabled>|null $outboundCallInterceptionEnabled
     */
    #[Optional(
        'outbound.call_interception_enabled',
        enum: OutboundCallInterceptionEnabled::class,
    )]
    public ?string $outboundCallInterceptionEnabled;

    /**
     * Filter by the ID of the outbound interception application.
     */
    #[Optional('outbound.interception_app_id')]
    public ?string $outboundInterceptionAppID;

    /**
     * Filter by the name of the outbound interception application.
     */
    #[Optional('outbound.interception_app_name')]
    public ?string $outboundInterceptionAppName;

    /**
     * Filter by phone number. Requires at least three digits.
     *              Non-numerical characters will result in no values being returned.
     */
    #[Optional('phone_number')]
    public ?string $phoneNumber;

    /**
     * Filter phone numbers by their source. Use 'ported' for numbers ported from other carriers, or 'purchased' for numbers bought directly from Telnyx.
     *
     * @var value-of<Source>|null $source
     */
    #[Optional(enum: Source::class)]
    public ?string $source;

    /**
     * Filter by phone number status.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * Filter by phone number tags.
     */
    #[Optional]
    public ?string $tag;

    /**
     * If present, filter to numbers that are ("true") or are not ("false") toll-free.
     *
     * @var value-of<TollFree>|null $tollFree
     */
    #[Optional('toll_free', enum: TollFree::class)]
    public ?string $tollFree;

    /**
     * Filter by voice connection name pattern matching.
     */
    #[Optional('voice.connection_name')]
    public ?VoiceConnectionName $voiceConnectionName;

    /**
     * Filter by usage_payment_method.
     *
     * @var value-of<VoiceUsagePaymentMethod>|null $voiceUsagePaymentMethod
     */
    #[Optional(
        'voice.usage_payment_method',
        enum: VoiceUsagePaymentMethod::class
    )]
    public ?string $voiceUsagePaymentMethod;

    /**
     * When true, returns numbers with no tags. When false, no tag filtering is applied.
     *
     * @var value-of<WithoutTags>|null $withoutTags
     */
    #[Optional('without_tags', enum: WithoutTags::class)]
    public ?string $withoutTags;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AllNumbers|value-of<AllNumbers>|null $allNumbers
     * @param CountryISOAlpha2Shape|null $countryISOAlpha2
     * @param EmergencyStatusShape|null $emergencyStatus
     * @param HasBundle|value-of<HasBundle>|null $hasBundle
     * @param InboundCallInterceptionEnabled|value-of<InboundCallInterceptionEnabled>|null $inboundCallInterceptionEnabled
     * @param MobileVoiceEnabled|value-of<MobileVoiceEnabled>|null $mobileVoiceEnabled
     * @param NoConnectionOrForwardOnly|value-of<NoConnectionOrForwardOnly>|null $noConnectionOrForwardOnly
     * @param NumberType|NumberTypeShape|null $numberType
     * @param OutboundCallInterceptionEnabled|value-of<OutboundCallInterceptionEnabled>|null $outboundCallInterceptionEnabled
     * @param Source|value-of<Source>|null $source
     * @param Status|value-of<Status>|null $status
     * @param TollFree|value-of<TollFree>|null $tollFree
     * @param VoiceConnectionName|VoiceConnectionNameShape|null $voiceConnectionName
     * @param VoiceUsagePaymentMethod|value-of<VoiceUsagePaymentMethod>|null $voiceUsagePaymentMethod
     * @param WithoutTags|value-of<WithoutTags>|null $withoutTags
     */
    public static function with(
        AllNumbers|string|null $allNumbers = null,
        ?string $billingGroupID = null,
        ?string $bundleID = null,
        ?string $connectionID = null,
        string|array|null $countryISOAlpha2 = null,
        ?string $customerReference = null,
        ?string $emergencyAddressID = null,
        EmergencyStatusValue|Operators|array|string|null $emergencyStatus = null,
        HasBundle|string|null $hasBundle = null,
        InboundCallInterceptionEnabled|string|null $inboundCallInterceptionEnabled = null,
        ?string $inboundInterceptionAppID = null,
        ?string $inboundInterceptionAppName = null,
        MobileVoiceEnabled|string|null $mobileVoiceEnabled = null,
        NoConnectionOrForwardOnly|string|null $noConnectionOrForwardOnly = null,
        NumberType|array|null $numberType = null,
        OutboundCallInterceptionEnabled|string|null $outboundCallInterceptionEnabled = null,
        ?string $outboundInterceptionAppID = null,
        ?string $outboundInterceptionAppName = null,
        ?string $phoneNumber = null,
        Source|string|null $source = null,
        Status|string|null $status = null,
        ?string $tag = null,
        TollFree|string|null $tollFree = null,
        VoiceConnectionName|array|null $voiceConnectionName = null,
        VoiceUsagePaymentMethod|string|null $voiceUsagePaymentMethod = null,
        WithoutTags|string|null $withoutTags = null,
    ): self {
        $self = new self;

        null !== $allNumbers && $self['allNumbers'] = $allNumbers;
        null !== $billingGroupID && $self['billingGroupID'] = $billingGroupID;
        null !== $bundleID && $self['bundleID'] = $bundleID;
        null !== $connectionID && $self['connectionID'] = $connectionID;
        null !== $countryISOAlpha2 && $self['countryISOAlpha2'] = $countryISOAlpha2;
        null !== $customerReference && $self['customerReference'] = $customerReference;
        null !== $emergencyAddressID && $self['emergencyAddressID'] = $emergencyAddressID;
        null !== $emergencyStatus && $self['emergencyStatus'] = $emergencyStatus;
        null !== $hasBundle && $self['hasBundle'] = $hasBundle;
        null !== $inboundCallInterceptionEnabled && $self['inboundCallInterceptionEnabled'] = $inboundCallInterceptionEnabled;
        null !== $inboundInterceptionAppID && $self['inboundInterceptionAppID'] = $inboundInterceptionAppID;
        null !== $inboundInterceptionAppName && $self['inboundInterceptionAppName'] = $inboundInterceptionAppName;
        null !== $mobileVoiceEnabled && $self['mobileVoiceEnabled'] = $mobileVoiceEnabled;
        null !== $noConnectionOrForwardOnly && $self['noConnectionOrForwardOnly'] = $noConnectionOrForwardOnly;
        null !== $numberType && $self['numberType'] = $numberType;
        null !== $outboundCallInterceptionEnabled && $self['outboundCallInterceptionEnabled'] = $outboundCallInterceptionEnabled;
        null !== $outboundInterceptionAppID && $self['outboundInterceptionAppID'] = $outboundInterceptionAppID;
        null !== $outboundInterceptionAppName && $self['outboundInterceptionAppName'] = $outboundInterceptionAppName;
        null !== $phoneNumber && $self['phoneNumber'] = $phoneNumber;
        null !== $source && $self['source'] = $source;
        null !== $status && $self['status'] = $status;
        null !== $tag && $self['tag'] = $tag;
        null !== $tollFree && $self['tollFree'] = $tollFree;
        null !== $voiceConnectionName && $self['voiceConnectionName'] = $voiceConnectionName;
        null !== $voiceUsagePaymentMethod && $self['voiceUsagePaymentMethod'] = $voiceUsagePaymentMethod;
        null !== $withoutTags && $self['withoutTags'] = $withoutTags;

        return $self;
    }

    /**
     * This parameter has no effect. It does not include deleted or ported-out numbers.
     *
     * @param AllNumbers|value-of<AllNumbers> $allNumbers
     */
    public function withAllNumbers(AllNumbers|string $allNumbers): self
    {
        $self = clone $this;
        $self['allNumbers'] = $allNumbers;

        return $self;
    }

    /**
     * Filter by the billing_group_id associated with phone numbers. To filter to only phone numbers that have no billing group associated them, set the value of this filter to the string 'null'.
     */
    public function withBillingGroupID(string $billingGroupID): self
    {
        $self = clone $this;
        $self['billingGroupID'] = $billingGroupID;

        return $self;
    }

    /**
     * Filter by the bundle the phone number is assigned to.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * Filter by connection_id.
     */
    public function withConnectionID(string $connectionID): self
    {
        $self = clone $this;
        $self['connectionID'] = $connectionID;

        return $self;
    }

    /**
     * Filter by phone number country ISO alpha-2 code. Can be a single value or an array of values.
     *
     * @param CountryISOAlpha2Shape $countryISOAlpha2
     */
    public function withCountryISOAlpha2(string|array $countryISOAlpha2): self
    {
        $self = clone $this;
        $self['countryISOAlpha2'] = $countryISOAlpha2;

        return $self;
    }

    /**
     * Filter numbers via the customer_reference set.
     */
    public function withCustomerReference(string $customerReference): self
    {
        $self = clone $this;
        $self['customerReference'] = $customerReference;

        return $self;
    }

    /**
     * Filter by the emergency_address_id associated with phone numbers. To filter only phone numbers that have no emergency address associated with them, set the value of this filter to the string 'null'.
     */
    public function withEmergencyAddressID(string $emergencyAddressID): self
    {
        $self = clone $this;
        $self['emergencyAddressID'] = $emergencyAddressID;

        return $self;
    }

    /**
     * Filter by emergency status using a scalar value (filter[emergency_status]) or nested equality (filter[emergency_status][eq]).
     *
     * @param EmergencyStatusShape $emergencyStatus
     */
    public function withEmergencyStatus(
        EmergencyStatusValue|Operators|array|string $emergencyStatus
    ): self {
        $self = clone $this;
        $self['emergencyStatus'] = $emergencyStatus;

        return $self;
    }

    /**
     * If "true", return only numbers assigned to a bundle. If "false", only numbers without a bundle.
     *
     * @param HasBundle|value-of<HasBundle> $hasBundle
     */
    public function withHasBundle(HasBundle|string $hasBundle): self
    {
        $self = clone $this;
        $self['hasBundle'] = $hasBundle;

        return $self;
    }

    /**
     * If "true", return only numbers with inbound call interception configured. If "false", only numbers without.
     *
     * @param InboundCallInterceptionEnabled|value-of<InboundCallInterceptionEnabled> $inboundCallInterceptionEnabled
     */
    public function withInboundCallInterceptionEnabled(
        InboundCallInterceptionEnabled|string $inboundCallInterceptionEnabled
    ): self {
        $self = clone $this;
        $self['inboundCallInterceptionEnabled'] = $inboundCallInterceptionEnabled;

        return $self;
    }

    /**
     * Filter by the ID of the inbound interception application.
     */
    public function withInboundInterceptionAppID(
        string $inboundInterceptionAppID
    ): self {
        $self = clone $this;
        $self['inboundInterceptionAppID'] = $inboundInterceptionAppID;

        return $self;
    }

    /**
     * Filter by the name of the inbound interception application.
     */
    public function withInboundInterceptionAppName(
        string $inboundInterceptionAppName
    ): self {
        $self = clone $this;
        $self['inboundInterceptionAppName'] = $inboundInterceptionAppName;

        return $self;
    }

    /**
     * If "true", return only numbers with mobile voice enabled.
     *
     * @param MobileVoiceEnabled|value-of<MobileVoiceEnabled> $mobileVoiceEnabled
     */
    public function withMobileVoiceEnabled(
        MobileVoiceEnabled|string $mobileVoiceEnabled
    ): self {
        $self = clone $this;
        $self['mobileVoiceEnabled'] = $mobileVoiceEnabled;

        return $self;
    }

    /**
     * If "true", return only numbers with no connection set or a connection that only forwards. Cannot be used with connection filters.
     *
     * @param NoConnectionOrForwardOnly|value-of<NoConnectionOrForwardOnly> $noConnectionOrForwardOnly
     */
    public function withNoConnectionOrForwardOnly(
        NoConnectionOrForwardOnly|string $noConnectionOrForwardOnly
    ): self {
        $self = clone $this;
        $self['noConnectionOrForwardOnly'] = $noConnectionOrForwardOnly;

        return $self;
    }

    /**
     * Filter phone numbers by phone number type.
     *
     * @param NumberType|NumberTypeShape $numberType
     */
    public function withNumberType(NumberType|array $numberType): self
    {
        $self = clone $this;
        $self['numberType'] = $numberType;

        return $self;
    }

    /**
     * If "true", return only numbers with outbound call interception configured. If "false", only numbers without.
     *
     * @param OutboundCallInterceptionEnabled|value-of<OutboundCallInterceptionEnabled> $outboundCallInterceptionEnabled
     */
    public function withOutboundCallInterceptionEnabled(
        OutboundCallInterceptionEnabled|string $outboundCallInterceptionEnabled
    ): self {
        $self = clone $this;
        $self['outboundCallInterceptionEnabled'] = $outboundCallInterceptionEnabled;

        return $self;
    }

    /**
     * Filter by the ID of the outbound interception application.
     */
    public function withOutboundInterceptionAppID(
        string $outboundInterceptionAppID
    ): self {
        $self = clone $this;
        $self['outboundInterceptionAppID'] = $outboundInterceptionAppID;

        return $self;
    }

    /**
     * Filter by the name of the outbound interception application.
     */
    public function withOutboundInterceptionAppName(
        string $outboundInterceptionAppName
    ): self {
        $self = clone $this;
        $self['outboundInterceptionAppName'] = $outboundInterceptionAppName;

        return $self;
    }

    /**
     * Filter by phone number. Requires at least three digits.
     *              Non-numerical characters will result in no values being returned.
     */
    public function withPhoneNumber(string $phoneNumber): self
    {
        $self = clone $this;
        $self['phoneNumber'] = $phoneNumber;

        return $self;
    }

    /**
     * Filter phone numbers by their source. Use 'ported' for numbers ported from other carriers, or 'purchased' for numbers bought directly from Telnyx.
     *
     * @param Source|value-of<Source> $source
     */
    public function withSource(Source|string $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * Filter by phone number status.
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
     * Filter by phone number tags.
     */
    public function withTag(string $tag): self
    {
        $self = clone $this;
        $self['tag'] = $tag;

        return $self;
    }

    /**
     * If present, filter to numbers that are ("true") or are not ("false") toll-free.
     *
     * @param TollFree|value-of<TollFree> $tollFree
     */
    public function withTollFree(TollFree|string $tollFree): self
    {
        $self = clone $this;
        $self['tollFree'] = $tollFree;

        return $self;
    }

    /**
     * Filter by voice connection name pattern matching.
     *
     * @param VoiceConnectionName|VoiceConnectionNameShape $voiceConnectionName
     */
    public function withVoiceConnectionName(
        VoiceConnectionName|array $voiceConnectionName
    ): self {
        $self = clone $this;
        $self['voiceConnectionName'] = $voiceConnectionName;

        return $self;
    }

    /**
     * Filter by usage_payment_method.
     *
     * @param VoiceUsagePaymentMethod|value-of<VoiceUsagePaymentMethod> $voiceUsagePaymentMethod
     */
    public function withVoiceUsagePaymentMethod(
        VoiceUsagePaymentMethod|string $voiceUsagePaymentMethod
    ): self {
        $self = clone $this;
        $self['voiceUsagePaymentMethod'] = $voiceUsagePaymentMethod;

        return $self;
    }

    /**
     * When true, returns numbers with no tags. When false, no tag filtering is applied.
     *
     * @param WithoutTags|value-of<WithoutTags> $withoutTags
     */
    public function withWithoutTags(WithoutTags|string $withoutTags): self
    {
        $self = clone $this;
        $self['withoutTags'] = $withoutTags;

        return $self;
    }
}
