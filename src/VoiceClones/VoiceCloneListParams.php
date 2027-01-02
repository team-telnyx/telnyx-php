<?php

declare(strict_types=1);

namespace Telnyx\VoiceClones;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\VoiceClones\VoiceCloneListParams\FilterModelID;
use Telnyx\VoiceClones\VoiceCloneListParams\FilterProvider;
use Telnyx\VoiceClones\VoiceCloneListParams\Sort;

/**
 * Returns a paginated list of voice clones belonging to the authenticated account.
 *
 * @see Telnyx\Services\VoiceClonesService::list()
 *
 * @phpstan-type VoiceCloneListParamsShape = array{
 *   filterImportable?: bool|null,
 *   filterModelID?: null|FilterModelID|value-of<FilterModelID>,
 *   filterName?: string|null,
 *   filterProvider?: null|FilterProvider|value-of<FilterProvider>,
 *   filterVoiceSampleID?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   sort?: null|Sort|value-of<Sort>,
 * }
 */
final class VoiceCloneListParams implements BaseModel
{
    /** @use SdkModel<VoiceCloneListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * When `true`, only voice clones that `POST /voice_samples/from_clone` accepts: uploaded clones with their own stored audio that do not back a voice sample yet.
     */
    #[Optional]
    public ?bool $filterImportable;

    /**
     * Filter by TTS model. Case-insensitive.
     *
     * @var value-of<FilterModelID>|null $filterModelID
     */
    #[Optional(enum: FilterModelID::class)]
    public ?string $filterModelID;

    /**
     * Case-insensitive substring filter on the name field.
     */
    #[Optional]
    public ?string $filterName;

    /**
     * Filter by voice synthesis provider. Case-insensitive.
     *
     * @var value-of<FilterProvider>|null $filterProvider
     */
    #[Optional(enum: FilterProvider::class)]
    public ?string $filterProvider;

    /**
     * Only voice clones created from, or turned into, this voice sample. A malformed ID returns an empty list.
     */
    #[Optional]
    public ?string $filterVoiceSampleID;

    /**
     * Page number for pagination (1-based).
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Number of results per page.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * Sort order. Prefix with `-` for descending. Defaults to `-created_at`.
     *
     * @var value-of<Sort>|null $sort
     */
    #[Optional(enum: Sort::class)]
    public ?string $sort;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param FilterModelID|value-of<FilterModelID>|null $filterModelID
     * @param FilterProvider|value-of<FilterProvider>|null $filterProvider
     * @param Sort|value-of<Sort>|null $sort
     */
    public static function with(
        ?bool $filterImportable = null,
        FilterModelID|string|null $filterModelID = null,
        ?string $filterName = null,
        FilterProvider|string|null $filterProvider = null,
        ?string $filterVoiceSampleID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        Sort|string|null $sort = null,
    ): self {
        $self = new self;

        null !== $filterImportable && $self['filterImportable'] = $filterImportable;
        null !== $filterModelID && $self['filterModelID'] = $filterModelID;
        null !== $filterName && $self['filterName'] = $filterName;
        null !== $filterProvider && $self['filterProvider'] = $filterProvider;
        null !== $filterVoiceSampleID && $self['filterVoiceSampleID'] = $filterVoiceSampleID;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $sort && $self['sort'] = $sort;

        return $self;
    }

    /**
     * When `true`, only voice clones that `POST /voice_samples/from_clone` accepts: uploaded clones with their own stored audio that do not back a voice sample yet.
     */
    public function withFilterImportable(bool $filterImportable): self
    {
        $self = clone $this;
        $self['filterImportable'] = $filterImportable;

        return $self;
    }

    /**
     * Filter by TTS model. Case-insensitive.
     *
     * @param FilterModelID|value-of<FilterModelID> $filterModelID
     */
    public function withFilterModelID(FilterModelID|string $filterModelID): self
    {
        $self = clone $this;
        $self['filterModelID'] = $filterModelID;

        return $self;
    }

    /**
     * Case-insensitive substring filter on the name field.
     */
    public function withFilterName(string $filterName): self
    {
        $self = clone $this;
        $self['filterName'] = $filterName;

        return $self;
    }

    /**
     * Filter by voice synthesis provider. Case-insensitive.
     *
     * @param FilterProvider|value-of<FilterProvider> $filterProvider
     */
    public function withFilterProvider(
        FilterProvider|string $filterProvider
    ): self {
        $self = clone $this;
        $self['filterProvider'] = $filterProvider;

        return $self;
    }

    /**
     * Only voice clones created from, or turned into, this voice sample. A malformed ID returns an empty list.
     */
    public function withFilterVoiceSampleID(string $filterVoiceSampleID): self
    {
        $self = clone $this;
        $self['filterVoiceSampleID'] = $filterVoiceSampleID;

        return $self;
    }

    /**
     * Page number for pagination (1-based).
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * Number of results per page.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Sort order. Prefix with `-` for descending. Defaults to `-created_at`.
     *
     * @param Sort|value-of<Sort> $sort
     */
    public function withSort(Sort|string $sort): self
    {
        $self = clone $this;
        $self['sort'] = $sort;

        return $self;
    }
}
