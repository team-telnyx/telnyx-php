<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface AudioWatermarkDetectionsContract
{
    /**
     * @api
     *
     * @param string|FileParam $file The audio file: WAV (PCM, µ-law, A-law, float), MP3, FLAC, OGG (Vorbis or Opus) or AIFF, up to 8 channels, 100 MB and 60 minutes per channel. Send each call leg on its own channel when you have them: a mono mix of both parties reads less reliably.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string|FileParam $file,
        RequestOptions|array|null $requestOptions = null
    ): AudioWatermarkDetectionNewResponse;
}
