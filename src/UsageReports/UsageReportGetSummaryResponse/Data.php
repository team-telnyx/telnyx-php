<?php

declare(strict_types=1);

namespace Telnyx\UsageReports\UsageReportGetSummaryResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\UsageReports\UsageReportGetSummaryResponse\Data\Cost;

/**
 * Usage of one product in the time range.
 *
 * @phpstan-import-type CostShape from \Telnyx\UsageReports\UsageReportGetSummaryResponse\Data\Cost
 *
 * @phpstan-type DataShape = array{
 *   costs?: list<Cost|CostShape>|null,
 *   product?: string|null,
 *   recordCount?: int|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Total cost per currency. Empty when the product records no cost.
     *
     * @var list<Cost>|null $costs
     */
    #[Optional(list: Cost::class)]
    public ?array $costs;

    /**
     * Product name, as accepted by the usage reports endpoint.
     */
    #[Optional]
    public ?string $product;

    /**
     * Number of usage records.
     */
    #[Optional('record_count')]
    public ?int $recordCount;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<Cost|CostShape>|null $costs
     */
    public static function with(
        ?array $costs = null,
        ?string $product = null,
        ?int $recordCount = null
    ): self {
        $self = new self;

        null !== $costs && $self['costs'] = $costs;
        null !== $product && $self['product'] = $product;
        null !== $recordCount && $self['recordCount'] = $recordCount;

        return $self;
    }

    /**
     * Total cost per currency. Empty when the product records no cost.
     *
     * @param list<Cost|CostShape> $costs
     */
    public function withCosts(array $costs): self
    {
        $self = clone $this;
        $self['costs'] = $costs;

        return $self;
    }

    /**
     * Product name, as accepted by the usage reports endpoint.
     */
    public function withProduct(string $product): self
    {
        $self = clone $this;
        $self['product'] = $product;

        return $self;
    }

    /**
     * Number of usage records.
     */
    public function withRecordCount(int $recordCount): self
    {
        $self = clone $this;
        $self['recordCount'] = $recordCount;

        return $self;
    }
}
