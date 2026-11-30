<?php

declare(strict_types=1);

namespace Telnyx\NumberLookup\NumberLookupGetResponse\Data\CallerIdentity;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Demographic detail for a person owner. Present on a successful lookup; its fields are null for a business.
 *
 * @phpstan-type DemographicsShape = array{
 *   ageRange?: string|null, gender?: string|null
 * }
 */
final class Demographics implements BaseModel
{
    /** @use SdkModel<DemographicsShape> */
    use SdkModel;

    /**
     * Owner's approximate age range. Null for a business or when not available.
     */
    #[Optional('age_range', nullable: true)]
    public ?string $ageRange;

    /**
     * Owner's gender as provided by the identity data source. Null for a business or when not available.
     */
    #[Optional(nullable: true)]
    public ?string $gender;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string|Omitted|null $ageRange = Omitted::VALUE,
        string|Omitted|null $gender = Omitted::VALUE,
    ): self {
        $self = new self;

        Omitted::VALUE !== $ageRange && $self['ageRange'] = $ageRange;
        Omitted::VALUE !== $gender && $self['gender'] = $gender;

        return $self;
    }

    /**
     * Owner's approximate age range. Null for a business or when not available.
     */
    public function withAgeRange(?string $ageRange): self
    {
        $self = clone $this;
        $self['ageRange'] = $ageRange;

        return $self;
    }

    /**
     * Owner's gender as provided by the identity data source. Null for a business or when not available.
     */
    public function withGender(?string $gender): self
    {
        $self = clone $this;
        $self['gender'] = $gender;

        return $self;
    }
}
