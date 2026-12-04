<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\FileParam;

/**
 * Upload an audio file and check whether it contains the watermark that Telnyx text-to-speech embeds in synthesized speech. The request is synchronous: the response carries the result. Every channel is read on its own, so in a call recorded with one channel per leg, the result shows which leg carries Telnyx TTS audio.
 *
 * Supported formats: WAV (PCM, µ-law, A-law, float), MP3, FLAC, OGG (Vorbis or Opus) and AIFF, with up to 8 channels. Audio from 8 kHz to 48 kHz is read at its own rate; other rates are resampled to 24 kHz first. The file can be up to 100 MB and 60 minutes per channel. AAC/M4A and video containers are not supported; convert them first.
 *
 * The audio is held in memory for the read only and is not stored. The response never contains the watermark payload or the organization the audio was synthesized for.
 *
 * For audio that is still coming in, use the WebSocket endpoint `wss://api.telnyx.com/v2/audio_watermark_detections/stream`.
 *
 * @see Telnyx\Services\AudioWatermarkDetectionsService::create()
 *
 * @phpstan-type AudioWatermarkDetectionCreateParamsShape = array{
 *   file: string|FileParam
 * }
 */
final class AudioWatermarkDetectionCreateParams implements BaseModel
{
    /** @use SdkModel<AudioWatermarkDetectionCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The audio file: WAV (PCM, µ-law, A-law, float), MP3, FLAC, OGG (Vorbis or Opus) or AIFF, up to 8 channels, 100 MB and 60 minutes per channel. Send each call leg on its own channel when you have them: a mono mix of both parties reads less reliably.
     */
    #[Required]
    public string $file;

    /**
     * `new AudioWatermarkDetectionCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AudioWatermarkDetectionCreateParams::with(file: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AudioWatermarkDetectionCreateParams)->withFile(...)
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
     */
    public static function with(string|FileParam $file): self
    {
        $self = new self;

        $self['file'] = $file;

        return $self;
    }

    /**
     * The audio file: WAV (PCM, µ-law, A-law, float), MP3, FLAC, OGG (Vorbis or Opus) or AIFF, up to 8 channels, 100 MB and 60 minutes per channel. Send each call leg on its own channel when you have them: a mono mix of both parties reads less reliably.
     */
    public function withFile(string|FileParam $file): self
    {
        $self = clone $this;
        $self['file'] = $file;

        return $self;
    }
}
