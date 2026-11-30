<?php

declare(strict_types=1);

namespace Telnyx\NumberLookup\NumberLookupGetResponse\Data;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\Address;
use Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\Demographics;
use Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\EntityType;
use Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\LineType;
use Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\Warning;

/**
 * Identity information for the phone number's owner — name and postal address plus additional identity, line, and demographic detail. Populated when `type=caller-identity` is requested. Person-only fields (name parts, demographics) are null for a business.
 *
 * @phpstan-import-type AddressShape from \Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\Address
 * @phpstan-import-type DemographicsShape from \Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity\Demographics
 *
 * @phpstan-type CallerIdentityShape = array{
 *   address?: null|Address|AddressShape,
 *   alternateNames?: list<string>|null,
 *   carrier?: string|null,
 *   confidenceScore?: float|null,
 *   countryCallingCode?: string|null,
 *   demographics?: null|Demographics|DemographicsShape,
 *   entityLinkedSince?: string|null,
 *   entityType?: null|EntityType|value-of<EntityType>,
 *   errorCode?: string|null,
 *   firstName?: string|null,
 *   industry?: list<string>|null,
 *   isCommercial?: bool|null,
 *   isPrepaid?: bool|null,
 *   isValid?: bool|null,
 *   lastName?: string|null,
 *   lineType?: null|LineType|value-of<LineType>,
 *   middleName?: string|null,
 *   name?: string|null,
 *   phoneNumber?: string|null,
 *   warnings?: list<Warning|value-of<Warning>>|null,
 * }
 */
final class CallerIdentity implements BaseModel
{
    /** @use SdkModel<CallerIdentityShape> */
    use SdkModel;

    /**
     * Postal address associated with the phone number's owner.
     */
    #[Optional]
    public ?Address $address;

    /**
     * Other names associated with the owner, de-duplicated. Null when not available.
     *
     * @var list<string>|null $alternateNames
     */
    #[Optional('alternate_names', list: 'string', nullable: true)]
    public ?array $alternateNames;

    /**
     * The identity data source's view of the carrier. May differ from the LRN-derived carrier data. Null when not available.
     */
    #[Optional(nullable: true)]
    public ?string $carrier;

    /**
     * How strongly the phone number is linked to the returned name, on a scale of 50 to 90 (higher means more supporting signals). Reflects signal strength, not probability: 70 indicates stronger, more consistent evidence than 60, not a 70% chance of being correct. As a guide, 70+ is high confidence, 60 moderate, and 50 limited. Below 50 no name is returned, so scores under 50 are never present.
     */
    #[Optional('confidence_score', nullable: true)]
    public ?float $confidenceScore;

    /**
     * The number's country calling (dial) code. Null when not available.
     */
    #[Optional('country_calling_code', nullable: true)]
    public ?string $countryCallingCode;

    /**
     * Demographic detail for a person owner. Present on a successful lookup; its fields are null for a business.
     */
    #[Optional(nullable: true)]
    public ?Demographics $demographics;

    /**
     * Approximate date the owner was first associated with this phone number, if available. Null when not available.
     */
    #[Optional('entity_linked_since', nullable: true)]
    public ?string $entityLinkedSince;

    /**
     * Whether the number's owner is a `person` or a `business`. Null when not available.
     *
     * @var value-of<EntityType>|null $entityType
     */
    #[Optional('entity_type', enum: EntityType::class, nullable: true)]
    public ?string $entityType;

    /**
     * A lookup-specific error code if the identity could not be resolved; otherwise null.
     */
    #[Optional('error_code', nullable: true)]
    public ?string $errorCode;

    /**
     * Owner's first name. Returned for a person; null for a business.
     */
    #[Optional('first_name', nullable: true)]
    public ?string $firstName;

    /**
     * Industries associated with a business owner. Empty array when none; null on a failed lookup.
     *
     * @var list<string>|null $industry
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $industry;

    /**
     * Whether the line is commercial (a business indicator). Null when not available.
     */
    #[Optional('is_commercial', nullable: true)]
    public ?bool $isCommercial;

    /**
     * Whether the line is prepaid. Null when not available.
     */
    #[Optional('is_prepaid', nullable: true)]
    public ?bool $isPrepaid;

    /**
     * The identity data source's view of whether the number is valid. May differ from the top-level `valid_number`, which comes from LRN data. Null when not available.
     */
    #[Optional('is_valid', nullable: true)]
    public ?bool $isValid;

    /**
     * Owner's last name. Returned for a person; null for a business.
     */
    #[Optional('last_name', nullable: true)]
    public ?string $lastName;

    /**
     * The identity data source's view of the line type, at finer granularity than `portability.line_type`. May disagree with `portability.*`, which comes from LRN data. Null when not available.
     *
     * @var value-of<LineType>|null $lineType
     */
    #[Optional('line_type', enum: LineType::class, nullable: true)]
    public ?string $lineType;

    /**
     * Owner's middle name. Returned for a person; null for a business.
     */
    #[Optional('middle_name', nullable: true)]
    public ?string $middleName;

    /**
     * The name associated with the phone number.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * The looked-up phone number, echoed back for request/response verification.
     */
    #[Optional('phone_number', nullable: true)]
    public ?string $phoneNumber;

    /**
     * Warnings about the request, as Telnyx-owned codes. Null or empty when there are none.
     *
     * @var list<value-of<Warning>>|null $warnings
     */
    #[Optional(list: Warning::class, nullable: true)]
    public ?array $warnings;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|Omitted|null $alternateNames
     * @param Omitted|Demographics|DemographicsShape|null $demographics
     * @param Omitted|EntityType|value-of<EntityType>|null $entityType
     * @param list<string>|Omitted|null $industry
     * @param Omitted|LineType|value-of<LineType>|null $lineType
     * @param list<Warning|value-of<Warning>>|Omitted|null $warnings
     * @param Address|AddressShape|null $address
     */
    public static function with(
        array|Omitted|null $alternateNames = Omitted::VALUE,
        string|Omitted|null $carrier = Omitted::VALUE,
        float|Omitted|null $confidenceScore = Omitted::VALUE,
        string|Omitted|null $countryCallingCode = Omitted::VALUE,
        Omitted|Demographics|array|null $demographics = Omitted::VALUE,
        string|Omitted|null $entityLinkedSince = Omitted::VALUE,
        Omitted|EntityType|string|null $entityType = Omitted::VALUE,
        string|Omitted|null $errorCode = Omitted::VALUE,
        string|Omitted|null $firstName = Omitted::VALUE,
        array|Omitted|null $industry = Omitted::VALUE,
        bool|Omitted|null $isCommercial = Omitted::VALUE,
        bool|Omitted|null $isPrepaid = Omitted::VALUE,
        bool|Omitted|null $isValid = Omitted::VALUE,
        string|Omitted|null $lastName = Omitted::VALUE,
        Omitted|LineType|string|null $lineType = Omitted::VALUE,
        string|Omitted|null $middleName = Omitted::VALUE,
        string|Omitted|null $name = Omitted::VALUE,
        string|Omitted|null $phoneNumber = Omitted::VALUE,
        array|Omitted|null $warnings = Omitted::VALUE,
        Address|array|null $address = null,
    ): self {
        $self = new self;

        null !== $address && $self['address'] = $address;
        Omitted::VALUE !== $alternateNames && $self['alternateNames'] = $alternateNames;
        Omitted::VALUE !== $carrier && $self['carrier'] = $carrier;
        Omitted::VALUE !== $confidenceScore && $self['confidenceScore'] = $confidenceScore;
        Omitted::VALUE !== $countryCallingCode && $self['countryCallingCode'] = $countryCallingCode;
        Omitted::VALUE !== $demographics && $self['demographics'] = $demographics;
        Omitted::VALUE !== $entityLinkedSince && $self['entityLinkedSince'] = $entityLinkedSince;
        Omitted::VALUE !== $entityType && $self['entityType'] = $entityType;
        Omitted::VALUE !== $errorCode && $self['errorCode'] = $errorCode;
        Omitted::VALUE !== $firstName && $self['firstName'] = $firstName;
        Omitted::VALUE !== $industry && $self['industry'] = $industry;
        Omitted::VALUE !== $isCommercial && $self['isCommercial'] = $isCommercial;
        Omitted::VALUE !== $isPrepaid && $self['isPrepaid'] = $isPrepaid;
        Omitted::VALUE !== $isValid && $self['isValid'] = $isValid;
        Omitted::VALUE !== $lastName && $self['lastName'] = $lastName;
        Omitted::VALUE !== $lineType && $self['lineType'] = $lineType;
        Omitted::VALUE !== $middleName && $self['middleName'] = $middleName;
        Omitted::VALUE !== $name && $self['name'] = $name;
        Omitted::VALUE !== $phoneNumber && $self['phoneNumber'] = $phoneNumber;
        Omitted::VALUE !== $warnings && $self['warnings'] = $warnings;

        return $self;
    }

    /**
     * Postal address associated with the phone number's owner.
     *
     * @param Address|AddressShape $address
     */
    public function withAddress(Address|array $address): self
    {
        $self = clone $this;
        $self['address'] = $address;

        return $self;
    }

    /**
     * Other names associated with the owner, de-duplicated. Null when not available.
     *
     * @param list<string>|null $alternateNames
     */
    public function withAlternateNames(?array $alternateNames): self
    {
        $self = clone $this;
        $self['alternateNames'] = $alternateNames;

        return $self;
    }

    /**
     * The identity data source's view of the carrier. May differ from the LRN-derived carrier data. Null when not available.
     */
    public function withCarrier(?string $carrier): self
    {
        $self = clone $this;
        $self['carrier'] = $carrier;

        return $self;
    }

    /**
     * How strongly the phone number is linked to the returned name, on a scale of 50 to 90 (higher means more supporting signals). Reflects signal strength, not probability: 70 indicates stronger, more consistent evidence than 60, not a 70% chance of being correct. As a guide, 70+ is high confidence, 60 moderate, and 50 limited. Below 50 no name is returned, so scores under 50 are never present.
     */
    public function withConfidenceScore(?float $confidenceScore): self
    {
        $self = clone $this;
        $self['confidenceScore'] = $confidenceScore;

        return $self;
    }

    /**
     * The number's country calling (dial) code. Null when not available.
     */
    public function withCountryCallingCode(?string $countryCallingCode): self
    {
        $self = clone $this;
        $self['countryCallingCode'] = $countryCallingCode;

        return $self;
    }

    /**
     * Demographic detail for a person owner. Present on a successful lookup; its fields are null for a business.
     *
     * @param Demographics|DemographicsShape|null $demographics
     */
    public function withDemographics(
        Demographics|array|null $demographics
    ): self {
        $self = clone $this;
        $self['demographics'] = $demographics;

        return $self;
    }

    /**
     * Approximate date the owner was first associated with this phone number, if available. Null when not available.
     */
    public function withEntityLinkedSince(?string $entityLinkedSince): self
    {
        $self = clone $this;
        $self['entityLinkedSince'] = $entityLinkedSince;

        return $self;
    }

    /**
     * Whether the number's owner is a `person` or a `business`. Null when not available.
     *
     * @param EntityType|value-of<EntityType>|null $entityType
     */
    public function withEntityType(EntityType|string|null $entityType): self
    {
        $self = clone $this;
        $self['entityType'] = $entityType;

        return $self;
    }

    /**
     * A lookup-specific error code if the identity could not be resolved; otherwise null.
     */
    public function withErrorCode(?string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * Owner's first name. Returned for a person; null for a business.
     */
    public function withFirstName(?string $firstName): self
    {
        $self = clone $this;
        $self['firstName'] = $firstName;

        return $self;
    }

    /**
     * Industries associated with a business owner. Empty array when none; null on a failed lookup.
     *
     * @param list<string>|null $industry
     */
    public function withIndustry(?array $industry): self
    {
        $self = clone $this;
        $self['industry'] = $industry;

        return $self;
    }

    /**
     * Whether the line is commercial (a business indicator). Null when not available.
     */
    public function withIsCommercial(?bool $isCommercial): self
    {
        $self = clone $this;
        $self['isCommercial'] = $isCommercial;

        return $self;
    }

    /**
     * Whether the line is prepaid. Null when not available.
     */
    public function withIsPrepaid(?bool $isPrepaid): self
    {
        $self = clone $this;
        $self['isPrepaid'] = $isPrepaid;

        return $self;
    }

    /**
     * The identity data source's view of whether the number is valid. May differ from the top-level `valid_number`, which comes from LRN data. Null when not available.
     */
    public function withIsValid(?bool $isValid): self
    {
        $self = clone $this;
        $self['isValid'] = $isValid;

        return $self;
    }

    /**
     * Owner's last name. Returned for a person; null for a business.
     */
    public function withLastName(?string $lastName): self
    {
        $self = clone $this;
        $self['lastName'] = $lastName;

        return $self;
    }

    /**
     * The identity data source's view of the line type, at finer granularity than `portability.line_type`. May disagree with `portability.*`, which comes from LRN data. Null when not available.
     *
     * @param LineType|value-of<LineType>|null $lineType
     */
    public function withLineType(LineType|string|null $lineType): self
    {
        $self = clone $this;
        $self['lineType'] = $lineType;

        return $self;
    }

    /**
     * Owner's middle name. Returned for a person; null for a business.
     */
    public function withMiddleName(?string $middleName): self
    {
        $self = clone $this;
        $self['middleName'] = $middleName;

        return $self;
    }

    /**
     * The name associated with the phone number.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The looked-up phone number, echoed back for request/response verification.
     */
    public function withPhoneNumber(?string $phoneNumber): self
    {
        $self = clone $this;
        $self['phoneNumber'] = $phoneNumber;

        return $self;
    }

    /**
     * Warnings about the request, as Telnyx-owned codes. Null or empty when there are none.
     *
     * @param list<Warning|value-of<Warning>>|null $warnings
     */
    public function withWarnings(?array $warnings): self
    {
        $self = clone $this;
        $self['warnings'] = $warnings;

        return $self;
    }
}
