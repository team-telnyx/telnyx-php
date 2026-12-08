<?php

declare(strict_types=1);

namespace Telnyx\PortingOrders\PortingOrderGetRequirementsResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type MetaShape = array{
 *   pageNumber: int,
 *   totalPages: int,
 *   pageSize?: int|null,
 *   totalResults?: int|null,
 *   missingRequirementTypeIDs?: list<string>|null,
 * }
 */
final class Meta implements BaseModel
{
    /** @use SdkModel<MetaShape> */
    use SdkModel;

    #[Required('page_number')]
    public int $pageNumber;

    #[Required('total_pages')]
    public int $totalPages;

    #[Optional('page_size')]
    public ?int $pageSize;

    #[Optional('total_results')]
    public ?int $totalResults;

    /**
     * Requirement type IDs from the full (unpaginated) requirement list for this porting order that are currently missing a value: required requirements still in requirement-info-pending status with no usable field value (null, empty, or whitespace-only). Bypassed requirements (required: false) are never included.
     *
     * @var list<string>|null $missingRequirementTypeIDs
     */
    #[Optional('missing_requirement_type_ids', list: 'string')]
    public ?array $missingRequirementTypeIDs;

    /**
     * `new Meta()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Meta::with(pageNumber: ..., totalPages: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Meta)->withPageNumber(...)->withTotalPages(...)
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
     * @param list<string>|null $missingRequirementTypeIDs
     */
    public static function with(
        int $pageNumber,
        int $totalPages,
        ?int $pageSize = null,
        ?int $totalResults = null,
        ?array $missingRequirementTypeIDs = null,
    ): self {
        $self = new self;

        $self['pageNumber'] = $pageNumber;
        $self['totalPages'] = $totalPages;

        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $totalResults && $self['totalResults'] = $totalResults;
        null !== $missingRequirementTypeIDs && $self['missingRequirementTypeIDs'] = $missingRequirementTypeIDs;

        return $self;
    }

    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    public function withTotalPages(int $totalPages): self
    {
        $self = clone $this;
        $self['totalPages'] = $totalPages;

        return $self;
    }

    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    public function withTotalResults(int $totalResults): self
    {
        $self = clone $this;
        $self['totalResults'] = $totalResults;

        return $self;
    }

    /**
     * Requirement type IDs from the full (unpaginated) requirement list for this porting order that are currently missing a value: required requirements still in requirement-info-pending status with no usable field value (null, empty, or whitespace-only). Bypassed requirements (required: false) are never included.
     *
     * @param list<string> $missingRequirementTypeIDs
     */
    public function withMissingRequirementTypeIDs(
        array $missingRequirementTypeIDs
    ): self {
        $self = clone $this;
        $self['missingRequirementTypeIDs'] = $missingRequirementTypeIDs;

        return $self;
    }
}
