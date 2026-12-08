<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionCreateParams;
use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface AudioWatermarkDetectionsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AudioWatermarkDetectionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AudioWatermarkDetectionNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|AudioWatermarkDetectionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
