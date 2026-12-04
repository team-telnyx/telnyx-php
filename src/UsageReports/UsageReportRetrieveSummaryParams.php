<?php

declare(strict_types=1);

namespace Telnyx\UsageReports;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * List the products the account has usage on in the time range, with the record count and the total cost in each currency. Products with no usage are omitted. Use it to find which products to request from the usage reports endpoint.
 *
 * Provide either `date_range` or both `start_date` and `end_date`. The time range can span at most 31 days. Usage is counted by the hour, so the range is widened to whole UTC hours, and `meta` returns the range that was counted.
 *
 * @see Telnyx\Services\UsageReportsService::retrieveSummary()
 *
 * @phpstan-type UsageReportRetrieveSummaryParamsShape = array{
 *   dateRange?: string|null,
 *   endDate?: string|null,
 *   startDate?: string|null,
 *   authorizationBearer?: string|null,
 * }
 */
final class UsageReportRetrieveSummaryParams implements BaseModel
{
    /** @use SdkModel<UsageReportRetrieveSummaryParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * A date literal that sets the time range, used instead of `start_date` and `end_date`. The range it resolves to can span at most 31 days.
     */
    #[Optional]
    public ?string $dateRange;

    /**
     * The end of the time range (exclusive). Usage is counted by the hour, so an hour that starts before the end is included in full. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ.
     */
    #[Optional]
    public ?string $endDate;

    /**
     * The start of the time range. Usage is counted by the hour, so the start is rounded down to the hour. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ.
     */
    #[Optional]
    public ?string $startDate;

    /**
     * Authenticates the request with your Telnyx API V2 KEY.
     */
    #[Optional]
    public ?string $authorizationBearer;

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
        ?string $dateRange = null,
        ?string $endDate = null,
        ?string $startDate = null,
        ?string $authorizationBearer = null,
    ): self {
        $self = new self;

        null !== $dateRange && $self['dateRange'] = $dateRange;
        null !== $endDate && $self['endDate'] = $endDate;
        null !== $startDate && $self['startDate'] = $startDate;
        null !== $authorizationBearer && $self['authorizationBearer'] = $authorizationBearer;

        return $self;
    }

    /**
     * A date literal that sets the time range, used instead of `start_date` and `end_date`. The range it resolves to can span at most 31 days.
     */
    public function withDateRange(string $dateRange): self
    {
        $self = clone $this;
        $self['dateRange'] = $dateRange;

        return $self;
    }

    /**
     * The end of the time range (exclusive). Usage is counted by the hour, so an hour that starts before the end is included in full. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ.
     */
    public function withEndDate(string $endDate): self
    {
        $self = clone $this;
        $self['endDate'] = $endDate;

        return $self;
    }

    /**
     * The start of the time range. Usage is counted by the hour, so the start is rounded down to the hour. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ.
     */
    public function withStartDate(string $startDate): self
    {
        $self = clone $this;
        $self['startDate'] = $startDate;

        return $self;
    }

    /**
     * Authenticates the request with your Telnyx API V2 KEY.
     */
    public function withAuthorizationBearer(string $authorizationBearer): self
    {
        $self = clone $this;
        $self['authorizationBearer'] = $authorizationBearer;

        return $self;
    }
}
