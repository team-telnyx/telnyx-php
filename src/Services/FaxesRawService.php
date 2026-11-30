<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\Faxes\Fax;
use Telnyx\Faxes\FaxCreateParams;
use Telnyx\Faxes\FaxCreateParams\PreviewFormat;
use Telnyx\Faxes\FaxGetResponse;
use Telnyx\Faxes\FaxListParams;
use Telnyx\Faxes\FaxListParams\Filter;
use Telnyx\Faxes\FaxNewResponse;
use Telnyx\Faxes\Quality;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\FaxesRawContract;

/**
 * Programmable fax command operations.
 *
 * @phpstan-import-type FilterShape from \Telnyx\Faxes\FaxListParams\Filter
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class FaxesRawService implements FaxesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Send a fax. Each media file is validated on its own:
     *
     * - **File size:** up to 50,000,000 bytes (50 MB) during media processing. Word, RTF, and text files are measured after conversion to PDF. A larger file fails with `file_size_limit_exceeded`. Uploads in the multipart `contents` field are limited to 20 MB.
     * - **Page count:** up to 350 pages. A longer file fails with `page_count_limit_exceeded`.
     * - **Page dimensions:** each PDF page's width and height (its MediaBox multiplied by its `/UserUnit`) can currently be up to 48 in (3,456 points); exactly 48 in is accepted. A larger page fails with `page_dimension_limit_exceeded`.
     *
     * Validation runs asynchronously after this request returns `202` and before any call is placed. A file that fails validation fails the fax, and the `fax.failed` webhook carries the matching `failure_reason`. See [Media requirements and limits](https://developers.telnyx.com/docs/programmable-fax/send-a-fax-api#media-requirements-and-limits).
     *
     * **Supported file formats:**
     *
     * - PDF (`application/pdf`)
     * - TIFF (`application/tiff`, `image/tiff`)
     * - JPEG (`image/jpeg`)
     * - PNG (`image/png`)
     * - Microsoft Word `.doc` (`application/msword`)
     * - Microsoft Word `.docx` (`application/vnd.openxmlformats-officedocument.wordprocessingml.document`)
     * - Rich Text Format `.rtf` (`application/rtf`)
     * - Plain text `.txt` (`text/plain`)
     *
     * **Expected Webhooks:**
     *
     * - `fax.queued`
     * - `fax.media.processed`
     * - `fax.sending.started`
     * - `fax.delivered`
     * - `fax.failed`
     *
     * @param array{
     *   connectionID: string,
     *   from: string,
     *   to: string,
     *   blackThreshold?: int,
     *   clientState?: string,
     *   fromDisplayName?: string,
     *   mediaName?: string,
     *   mediaURL?: string,
     *   monochrome?: bool,
     *   previewFormat?: PreviewFormat|value-of<PreviewFormat>,
     *   quality?: Quality|value-of<Quality>,
     *   storeMedia?: bool,
     *   storePreview?: bool,
     *   t38Enabled?: bool,
     *   webhookURL?: string,
     * }|FaxCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<FaxNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|FaxCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = FaxCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'faxes',
            body: (object) $parsed,
            options: $options,
            convert: FaxNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns the details of a single fax, including its current status.
     *
     * @param string $id the unique identifier of a fax
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<FaxGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['faxes/%1$s', $id],
            options: $requestOptions,
            convert: FaxGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Retrieve a paginated list of faxes sent or received on your account.
     *
     * @param array{
     *   filter?: Filter|FilterShape, pageNumber?: int, pageSize?: int
     * }|FaxListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<Fax>>
     *
     * @throws APIException
     */
    public function list(
        array|FaxListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = FaxListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'faxes',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: Fax::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Delete a fax resource from your account.
     *
     * @param string $id the unique identifier of a fax
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['faxes/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }
}
