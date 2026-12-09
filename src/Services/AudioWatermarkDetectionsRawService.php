<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionCreateParams;
use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AudioWatermarkDetectionsRawContract;

/**
 * Detect the Telnyx text-to-speech watermark in audio.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class AudioWatermarkDetectionsRawService implements AudioWatermarkDetectionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Upload an audio file and check whether it contains the watermark that Telnyx text-to-speech embeds in synthesized speech. The request is synchronous: the response carries the result. Every channel is read on its own, so in a call recorded with one channel per leg, the result shows which leg carries Telnyx TTS audio.
     *
     * Supported formats: WAV (PCM, µ-law, A-law, float), MP3, FLAC, OGG (Vorbis or Opus) and AIFF, with up to 8 channels. Audio from 8 kHz to 48 kHz is read at its own rate; other rates are resampled to 24 kHz first. The file can be up to 100 MB and 60 minutes per channel. AAC/M4A and video containers are not supported; convert them first.
     *
     * The audio is held in memory for the read only and is not stored. The response never contains the watermark payload or the organization the audio was synthesized for.
     *
     * For audio that is still coming in, use the WebSocket endpoint `wss://api.telnyx.com/v2/audio_watermark_detections/stream`.
     *
     * @param array{file: string|FileParam}|AudioWatermarkDetectionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AudioWatermarkDetectionNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|AudioWatermarkDetectionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AudioWatermarkDetectionCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'audio_watermark_detections',
            headers: ['Content-Type' => 'multipart/form-data'],
            body: (object) $parsed,
            options: $options,
            convert: AudioWatermarkDetectionNewResponse::class,
        );
    }
}
