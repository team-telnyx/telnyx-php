<?php

declare(strict_types=1);

namespace Telnyx\AvailablePhoneNumbers\AvailablePhoneNumberListParams;

use Telnyx\AvailablePhoneNumbers\AvailablePhoneNumberListParams\Filter\Feature;
use Telnyx\AvailablePhoneNumbers\AvailablePhoneNumberListParams\Filter\PhoneNumber;
use Telnyx\AvailablePhoneNumbers\AvailablePhoneNumberListParams\Filter\PhoneNumberType;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Consolidated filter parameter (deepObject style). Originally: filter[phone_number], filter[locality], filter[administrative_area], filter[country_code], filter[national_destination_code], filter[rate_center], filter[phone_number_type], filter[features], filter[limit], filter[best_effort], filter[quickship], filter[reservable], filter[exclude_held_numbers].
 *
 * @phpstan-import-type PhoneNumberShape from \Telnyx\AvailablePhoneNumbers\AvailablePhoneNumberListParams\Filter\PhoneNumber
 *
 * @phpstan-type FilterShape = array{
 *   administrativeArea?: string|null,
 *   agedNumbers?: bool|null,
 *   bestEffort?: bool|null,
 *   consecutive?: int|null,
 *   countryCode?: string|null,
 *   excludeHeldNumbers?: bool|null,
 *   excludePrevOwnedNumbers?: bool|null,
 *   features?: list<Feature|value-of<Feature>>|null,
 *   internationalSMSCapable?: bool|null,
 *   limit?: int|null,
 *   locality?: string|null,
 *   nationalDestinationCode?: list<string>|null,
 *   onlyReservedNumbers?: bool|null,
 *   phoneNumber?: null|PhoneNumber|PhoneNumberShape,
 *   phoneNumberType?: null|PhoneNumberType|value-of<PhoneNumberType>,
 *   quickship?: bool|null,
 *   rateCenter?: string|null,
 *   reservable?: bool|null,
 *   telnyxBundle?: bool|null,
 * }
 */
final class Filter implements BaseModel
{
    /** @use SdkModel<FilterShape> */
    use SdkModel;

    /**
     * Find numbers in a particular US state or CA province.
     */
    #[Optional('administrative_area')]
    public ?string $administrativeArea;

    /**
     * When true, filters available warehouse inventory to numbers whose modified_on timestamp is at least 120 days old. Reserved or held numbers are not subject to this age condition; behavior for other inventory providers may differ.
     */
    #[Optional('aged_numbers')]
    public ?bool $agedNumbers;

    /**
     * Filter to determine if best effort results should be included. Only available in USA/CANADA.
     */
    #[Optional('best_effort')]
    public ?bool $bestEffort;

    /**
     * Return consecutive blocks of available numbers. Determines the block size for consecutive number search.
     */
    #[Optional]
    public ?int $consecutive;

    /**
     * Filter phone numbers by country.
     */
    #[Optional('country_code')]
    public ?string $countryCode;

    /**
     * Filter to exclude phone numbers that are currently on hold/reserved for your account.
     */
    #[Optional('exclude_held_numbers')]
    public ?bool $excludeHeldNumbers;

    /**
     * When true, excludes numbers previously owned by the account.
     */
    #[Optional('exclude_prev_owned_numbers')]
    public ?bool $excludePrevOwnedNumbers;

    /**
     * Filter phone numbers with specific features.
     *
     * @var list<value-of<Feature>>|null $features
     */
    #[Optional(list: Feature::class)]
    public ?array $features;

    /**
     * Filter to numbers that support international SMS.
     */
    #[Optional('international_sms_capable')]
    public ?bool $internationalSMSCapable;

    /**
     * Limits the number of results. Defaults to 50. Values above the normal limit of 500 are clamped; account-specific limits may differ.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Filter phone numbers by city.
     */
    #[Optional]
    public ?string $locality;

    /**
     * Filter by the national destination code (area code) of the number. Accepts a single value, a comma-separated list, or repeated parameters.
     *
     * @var list<string>|null $nationalDestinationCode
     */
    #[Optional('national_destination_code', list: 'string')]
    public ?array $nationalDestinationCode;

    /**
     * When true, returns only numbers currently reserved for the account.
     */
    #[Optional('only_reserved_numbers')]
    public ?bool $onlyReservedNumbers;

    /**
     * Filter phone numbers by pattern matching.
     */
    #[Optional('phone_number')]
    public ?PhoneNumber $phoneNumber;

    /**
     * Filter phone numbers by number type.
     *
     * @var value-of<PhoneNumberType>|null $phoneNumberType
     */
    #[Optional('phone_number_type', enum: PhoneNumberType::class)]
    public ?string $phoneNumberType;

    /**
     * Filter to exclude phone numbers that need additional time after to purchase to activate. Only applicable for +1 toll_free numbers.
     */
    #[Optional]
    public ?bool $quickship;

    /**
     * Filter phone numbers by rate center. This filter is only applicable to USA and Canada numbers.
     */
    #[Optional('rate_center')]
    public ?string $rateCenter;

    /**
     * Filter to ensure only numbers that can be reserved are included in the results.
     */
    #[Optional]
    public ?bool $reservable;

    /**
     * When true, filters for numbers eligible for a Telnyx bundle, not numbers already assigned to a bundle.
     */
    #[Optional('telnyx_bundle')]
    public ?bool $telnyxBundle;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<Feature|value-of<Feature>>|null $features
     * @param list<string>|null $nationalDestinationCode
     * @param PhoneNumber|PhoneNumberShape|null $phoneNumber
     * @param PhoneNumberType|value-of<PhoneNumberType>|null $phoneNumberType
     */
    public static function with(
        ?string $administrativeArea = null,
        ?bool $agedNumbers = null,
        ?bool $bestEffort = null,
        ?int $consecutive = null,
        ?string $countryCode = null,
        ?bool $excludeHeldNumbers = null,
        ?bool $excludePrevOwnedNumbers = null,
        ?array $features = null,
        ?bool $internationalSMSCapable = null,
        ?int $limit = null,
        ?string $locality = null,
        ?array $nationalDestinationCode = null,
        ?bool $onlyReservedNumbers = null,
        PhoneNumber|array|null $phoneNumber = null,
        PhoneNumberType|string|null $phoneNumberType = null,
        ?bool $quickship = null,
        ?string $rateCenter = null,
        ?bool $reservable = null,
        ?bool $telnyxBundle = null,
    ): self {
        $self = new self;

        null !== $administrativeArea && $self['administrativeArea'] = $administrativeArea;
        null !== $agedNumbers && $self['agedNumbers'] = $agedNumbers;
        null !== $bestEffort && $self['bestEffort'] = $bestEffort;
        null !== $consecutive && $self['consecutive'] = $consecutive;
        null !== $countryCode && $self['countryCode'] = $countryCode;
        null !== $excludeHeldNumbers && $self['excludeHeldNumbers'] = $excludeHeldNumbers;
        null !== $excludePrevOwnedNumbers && $self['excludePrevOwnedNumbers'] = $excludePrevOwnedNumbers;
        null !== $features && $self['features'] = $features;
        null !== $internationalSMSCapable && $self['internationalSMSCapable'] = $internationalSMSCapable;
        null !== $limit && $self['limit'] = $limit;
        null !== $locality && $self['locality'] = $locality;
        null !== $nationalDestinationCode && $self['nationalDestinationCode'] = $nationalDestinationCode;
        null !== $onlyReservedNumbers && $self['onlyReservedNumbers'] = $onlyReservedNumbers;
        null !== $phoneNumber && $self['phoneNumber'] = $phoneNumber;
        null !== $phoneNumberType && $self['phoneNumberType'] = $phoneNumberType;
        null !== $quickship && $self['quickship'] = $quickship;
        null !== $rateCenter && $self['rateCenter'] = $rateCenter;
        null !== $reservable && $self['reservable'] = $reservable;
        null !== $telnyxBundle && $self['telnyxBundle'] = $telnyxBundle;

        return $self;
    }

    /**
     * Find numbers in a particular US state or CA province.
     */
    public function withAdministrativeArea(string $administrativeArea): self
    {
        $self = clone $this;
        $self['administrativeArea'] = $administrativeArea;

        return $self;
    }

    /**
     * When true, filters available warehouse inventory to numbers whose modified_on timestamp is at least 120 days old. Reserved or held numbers are not subject to this age condition; behavior for other inventory providers may differ.
     */
    public function withAgedNumbers(bool $agedNumbers): self
    {
        $self = clone $this;
        $self['agedNumbers'] = $agedNumbers;

        return $self;
    }

    /**
     * Filter to determine if best effort results should be included. Only available in USA/CANADA.
     */
    public function withBestEffort(bool $bestEffort): self
    {
        $self = clone $this;
        $self['bestEffort'] = $bestEffort;

        return $self;
    }

    /**
     * Return consecutive blocks of available numbers. Determines the block size for consecutive number search.
     */
    public function withConsecutive(int $consecutive): self
    {
        $self = clone $this;
        $self['consecutive'] = $consecutive;

        return $self;
    }

    /**
     * Filter phone numbers by country.
     */
    public function withCountryCode(string $countryCode): self
    {
        $self = clone $this;
        $self['countryCode'] = $countryCode;

        return $self;
    }

    /**
     * Filter to exclude phone numbers that are currently on hold/reserved for your account.
     */
    public function withExcludeHeldNumbers(bool $excludeHeldNumbers): self
    {
        $self = clone $this;
        $self['excludeHeldNumbers'] = $excludeHeldNumbers;

        return $self;
    }

    /**
     * When true, excludes numbers previously owned by the account.
     */
    public function withExcludePrevOwnedNumbers(
        bool $excludePrevOwnedNumbers
    ): self {
        $self = clone $this;
        $self['excludePrevOwnedNumbers'] = $excludePrevOwnedNumbers;

        return $self;
    }

    /**
     * Filter phone numbers with specific features.
     *
     * @param list<Feature|value-of<Feature>> $features
     */
    public function withFeatures(array $features): self
    {
        $self = clone $this;
        $self['features'] = $features;

        return $self;
    }

    /**
     * Filter to numbers that support international SMS.
     */
    public function withInternationalSMSCapable(
        bool $internationalSMSCapable
    ): self {
        $self = clone $this;
        $self['internationalSMSCapable'] = $internationalSMSCapable;

        return $self;
    }

    /**
     * Limits the number of results. Defaults to 50. Values above the normal limit of 500 are clamped; account-specific limits may differ.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Filter phone numbers by city.
     */
    public function withLocality(string $locality): self
    {
        $self = clone $this;
        $self['locality'] = $locality;

        return $self;
    }

    /**
     * Filter by the national destination code (area code) of the number. Accepts a single value, a comma-separated list, or repeated parameters.
     *
     * @param list<string> $nationalDestinationCode
     */
    public function withNationalDestinationCode(
        array $nationalDestinationCode
    ): self {
        $self = clone $this;
        $self['nationalDestinationCode'] = $nationalDestinationCode;

        return $self;
    }

    /**
     * When true, returns only numbers currently reserved for the account.
     */
    public function withOnlyReservedNumbers(bool $onlyReservedNumbers): self
    {
        $self = clone $this;
        $self['onlyReservedNumbers'] = $onlyReservedNumbers;

        return $self;
    }

    /**
     * Filter phone numbers by pattern matching.
     *
     * @param PhoneNumber|PhoneNumberShape $phoneNumber
     */
    public function withPhoneNumber(PhoneNumber|array $phoneNumber): self
    {
        $self = clone $this;
        $self['phoneNumber'] = $phoneNumber;

        return $self;
    }

    /**
     * Filter phone numbers by number type.
     *
     * @param PhoneNumberType|value-of<PhoneNumberType> $phoneNumberType
     */
    public function withPhoneNumberType(
        PhoneNumberType|string $phoneNumberType
    ): self {
        $self = clone $this;
        $self['phoneNumberType'] = $phoneNumberType;

        return $self;
    }

    /**
     * Filter to exclude phone numbers that need additional time after to purchase to activate. Only applicable for +1 toll_free numbers.
     */
    public function withQuickship(bool $quickship): self
    {
        $self = clone $this;
        $self['quickship'] = $quickship;

        return $self;
    }

    /**
     * Filter phone numbers by rate center. This filter is only applicable to USA and Canada numbers.
     */
    public function withRateCenter(string $rateCenter): self
    {
        $self = clone $this;
        $self['rateCenter'] = $rateCenter;

        return $self;
    }

    /**
     * Filter to ensure only numbers that can be reserved are included in the results.
     */
    public function withReservable(bool $reservable): self
    {
        $self = clone $this;
        $self['reservable'] = $reservable;

        return $self;
    }

    /**
     * When true, filters for numbers eligible for a Telnyx bundle, not numbers already assigned to a bundle.
     */
    public function withTelnyxBundle(bool $telnyxBundle): self
    {
        $self = clone $this;
        $self['telnyxBundle'] = $telnyxBundle;

        return $self;
    }
}
