<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\UsageReportsContract;
use Telnyx\UsageReports\UsageReportGetOptionsResponse;
use Telnyx\UsageReports\UsageReportGetSummaryResponse;
use Telnyx\UsageReports\UsageReportListParams\Format;

/**
 * Usage data reporting across Telnyx products.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class UsageReportsService implements UsageReportsContract
{
    /**
     * @api
     */
    public UsageReportsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UsageReportsRawService($client);
    }

    /**
     * @api
     *
     * Get Telnyx usage data by product, broken out by the specified dimensions
     *
     * @param list<string> $dimensions Query param: Breakout by specified product dimensions
     * @param list<string> $metrics Query param: Specified product usage values
     * @param string $product Query param: Product to report on, for example `sip-trunking` or `messaging`. The valid values are the `product` values returned by `GET /usage_reports/options`; `GET /usage_reports/summary` returns the products with usage in a time range.
     * @param string $dateRange Query param: A more user-friendly way to specify the timespan you want to filter by. More options can be found in the Telnyx API Reference docs.
     * @param string $endDate Query param: The end date for the time range you are interested in. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ
     * @param string $filter Query param: Filter records on dimensions
     * @param Format|value-of<Format> $format Query param: Specify the response format (csv or json). JSON is returned by default, even if not specified.
     * @param bool $managedAccounts query param: Return the aggregations for all Managed Accounts under the user making the request
     * @param int $pageNumber Query param
     * @param int $pageSize Query param
     * @param list<string> $sort Query param: Specifies the sort order for results
     * @param string $startDate Query param: The start date for the time range you are interested in. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ
     * @param string $authorizationBearer Header param: Authenticates the request with your Telnyx API V2 KEY
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<array<string,mixed>>
     *
     * @throws APIException
     */
    public function list(
        array $dimensions,
        array $metrics,
        string $product,
        ?string $dateRange = null,
        ?string $endDate = null,
        ?string $filter = null,
        Format|string|null $format = null,
        ?bool $managedAccounts = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?array $sort = null,
        ?string $startDate = null,
        ?string $authorizationBearer = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'dimensions' => $dimensions,
                'metrics' => $metrics,
                'product' => $product,
                'dateRange' => $dateRange ?? Omitted::VALUE,
                'endDate' => $endDate ?? Omitted::VALUE,
                'filter' => $filter ?? Omitted::VALUE,
                'format' => $format ?? Omitted::VALUE,
                'managedAccounts' => $managedAccounts ?? Omitted::VALUE,
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
                'sort' => $sort ?? Omitted::VALUE,
                'startDate' => $startDate ?? Omitted::VALUE,
                'authorizationBearer' => $authorizationBearer ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get the Usage Reports options for querying usage, including the products available and their respective metrics and dimensions
     *
     * @param string $product Query param: Product to return options (dimensions and metrics) for, for example `sip-trunking` or `messaging`. Omit it to return every product, which is the full list of valid `product` values.
     * @param string $authorizationBearer Header param: Authenticates the request with your Telnyx API V2 KEY
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function getOptions(
        ?string $product = null,
        ?string $authorizationBearer = null,
        RequestOptions|array|null $requestOptions = null,
    ): UsageReportGetOptionsResponse {
        $params = array_filter(
            [
                'product' => $product ?? Omitted::VALUE,
                'authorizationBearer' => $authorizationBearer ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->getOptions(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the products the account has usage on in the time range, with the record count and the total cost in each currency. Products with no usage are omitted. Use it to find which products to request from the usage reports endpoint.
     *
     * Provide either `date_range` or both `start_date` and `end_date`. The time range can span at most 31 days. Usage is counted by the hour, so the range is widened to whole UTC hours, and `meta` returns the range that was counted.
     *
     * @param string $dateRange Query param: A date literal that sets the time range, used instead of `start_date` and `end_date`. The range it resolves to can span at most 31 days.
     * @param string $endDate Query param: The end of the time range (exclusive). Usage is counted by the hour, so an hour that starts before the end is included in full. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ
     * @param string $startDate Query param: The start of the time range. Usage is counted by the hour, so the start is rounded down to the hour. The maximum time range is 31 days. Format: YYYY-MM-DDTHH:mm:ssZ
     * @param string $authorizationBearer Header param: Authenticates the request with your Telnyx API V2 KEY
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveSummary(
        ?string $dateRange = null,
        ?string $endDate = null,
        ?string $startDate = null,
        ?string $authorizationBearer = null,
        RequestOptions|array|null $requestOptions = null,
    ): UsageReportGetSummaryResponse {
        $params = array_filter(
            [
                'dateRange' => $dateRange ?? Omitted::VALUE,
                'endDate' => $endDate ?? Omitted::VALUE,
                'startDate' => $startDate ?? Omitted::VALUE,
                'authorizationBearer' => $authorizationBearer ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveSummary(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
