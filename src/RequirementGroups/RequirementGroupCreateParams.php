<?php

declare(strict_types=1);

namespace Telnyx\RequirementGroups;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\RequirementGroups\RequirementGroupCreateParams\Action;
use Telnyx\RequirementGroups\RequirementGroupCreateParams\EndUserType;
use Telnyx\RequirementGroups\RequirementGroupCreateParams\PhoneNumberType;
use Telnyx\RequirementGroups\RequirementGroupCreateParams\RegulatoryRequirement;

/**
 * Creates a regulatory requirement group for a country, number type, and ordering or porting action. Optional customer-reference and requirement values are retained on the created group. Where the requirements that apply depend on who holds the numbers (currently India, `IN`), `end_user_type` is required: send it at creation and then read `regulatory_requirements` from `GET /requirement_groups/{id}` to see which values must be supplied.
 *
 * @see Telnyx\Services\RequirementGroupsService::create()
 *
 * @phpstan-import-type RegulatoryRequirementShape from \Telnyx\RequirementGroups\RequirementGroupCreateParams\RegulatoryRequirement
 *
 * @phpstan-type RequirementGroupCreateParamsShape = array{
 *   action: Action|value-of<Action>,
 *   countryCode: string,
 *   phoneNumberType: PhoneNumberType|value-of<PhoneNumberType>,
 *   customerReference?: string|null,
 *   endUserType?: null|EndUserType|value-of<EndUserType>,
 *   regulatoryRequirements?: list<RegulatoryRequirement|RegulatoryRequirementShape>|null,
 * }
 */
final class RequirementGroupCreateParams implements BaseModel
{
    /** @use SdkModel<RequirementGroupCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var value-of<Action> $action */
    #[Required(enum: Action::class)]
    public string $action;

    /**
     * ISO alpha 2 country code.
     */
    #[Required('country_code')]
    public string $countryCode;

    /** @var value-of<PhoneNumberType> $phoneNumberType */
    #[Required('phone_number_type', enum: PhoneNumberType::class)]
    public string $phoneNumberType;

    #[Optional('customer_reference')]
    public ?string $customerReference;

    /**
     * Who will hold the phone numbers ordered with this requirement group: a business (`company`) or a person (`individual`). Accepted for any country. Required where the regulatory requirements that apply differ for a company and for an individual, which is currently India (`IN`); omitting it there returns `422`. Optional elsewhere. This value is accepted on create, cannot be changed afterwards, and is not returned in the requirement group response.
     *
     * @var value-of<EndUserType>|null $endUserType
     */
    #[Optional('end_user_type', enum: EndUserType::class)]
    public ?string $endUserType;

    /** @var list<RegulatoryRequirement>|null $regulatoryRequirements */
    #[Optional('regulatory_requirements', list: RegulatoryRequirement::class)]
    public ?array $regulatoryRequirements;

    /**
     * `new RequirementGroupCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RequirementGroupCreateParams::with(
     *   action: ..., countryCode: ..., phoneNumberType: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RequirementGroupCreateParams)
     *   ->withAction(...)
     *   ->withCountryCode(...)
     *   ->withPhoneNumberType(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Action|value-of<Action> $action
     * @param PhoneNumberType|value-of<PhoneNumberType> $phoneNumberType
     * @param EndUserType|value-of<EndUserType>|null $endUserType
     * @param list<RegulatoryRequirement|RegulatoryRequirementShape>|null $regulatoryRequirements
     */
    public static function with(
        Action|string $action,
        string $countryCode,
        PhoneNumberType|string $phoneNumberType,
        ?string $customerReference = null,
        EndUserType|string|null $endUserType = null,
        ?array $regulatoryRequirements = null,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['countryCode'] = $countryCode;
        $self['phoneNumberType'] = $phoneNumberType;

        null !== $customerReference && $self['customerReference'] = $customerReference;
        null !== $endUserType && $self['endUserType'] = $endUserType;
        null !== $regulatoryRequirements && $self['regulatoryRequirements'] = $regulatoryRequirements;

        return $self;
    }

    /**
     * @param Action|value-of<Action> $action
     */
    public function withAction(Action|string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * ISO alpha 2 country code.
     */
    public function withCountryCode(string $countryCode): self
    {
        $self = clone $this;
        $self['countryCode'] = $countryCode;

        return $self;
    }

    /**
     * @param PhoneNumberType|value-of<PhoneNumberType> $phoneNumberType
     */
    public function withPhoneNumberType(
        PhoneNumberType|string $phoneNumberType
    ): self {
        $self = clone $this;
        $self['phoneNumberType'] = $phoneNumberType;

        return $self;
    }

    public function withCustomerReference(string $customerReference): self
    {
        $self = clone $this;
        $self['customerReference'] = $customerReference;

        return $self;
    }

    /**
     * Who will hold the phone numbers ordered with this requirement group: a business (`company`) or a person (`individual`). Accepted for any country. Required where the regulatory requirements that apply differ for a company and for an individual, which is currently India (`IN`); omitting it there returns `422`. Optional elsewhere. This value is accepted on create, cannot be changed afterwards, and is not returned in the requirement group response.
     *
     * @param EndUserType|value-of<EndUserType> $endUserType
     */
    public function withEndUserType(EndUserType|string $endUserType): self
    {
        $self = clone $this;
        $self['endUserType'] = $endUserType;

        return $self;
    }

    /**
     * @param list<RegulatoryRequirement|RegulatoryRequirementShape> $regulatoryRequirements
     */
    public function withRegulatoryRequirements(
        array $regulatoryRequirements
    ): self {
        $self = clone $this;
        $self['regulatoryRequirements'] = $regulatoryRequirements;

        return $self;
    }
}
