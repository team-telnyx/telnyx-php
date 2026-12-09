<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * What was read.
 *
 * @phpstan-type AudioShape = array{
 *   channels: int, durationMillis: int, format: string, sampleRate: int
 * }
 */
final class Audio implements BaseModel
{
    /** @use SdkModel<AudioShape> */
    use SdkModel;

    /**
     * Number of channels read.
     */
    #[Required]
    public int $channels;

    /**
     * Duration of the audio, in milliseconds.
     */
    #[Required('duration_millis')]
    public int $durationMillis;

    /**
     * Container format of the file as detected, in lower case: for example `wav`, `mp3`, `flac`, `ogg` or `aiff`. On the WebSocket stream, the `format` query parameter.
     */
    #[Required]
    public string $format;

    /**
     * Sample rate the audio was read at, in Hz. It is the file's own rate from 8000 to 48000, and 24000 for files resampled from a rate outside that range.
     */
    #[Required('sample_rate')]
    public int $sampleRate;

    /**
     * `new Audio()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Audio::with(channels: ..., durationMillis: ..., format: ..., sampleRate: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Audio)
     *   ->withChannels(...)
     *   ->withDurationMillis(...)
     *   ->withFormat(...)
     *   ->withSampleRate(...)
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
    public static function with(
        int $channels,
        int $durationMillis,
        string $format,
        int $sampleRate
    ): self {
        $self = new self;

        $self['channels'] = $channels;
        $self['durationMillis'] = $durationMillis;
        $self['format'] = $format;
        $self['sampleRate'] = $sampleRate;

        return $self;
    }

    /**
     * Number of channels read.
     */
    public function withChannels(int $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * Duration of the audio, in milliseconds.
     */
    public function withDurationMillis(int $durationMillis): self
    {
        $self = clone $this;
        $self['durationMillis'] = $durationMillis;

        return $self;
    }

    /**
     * Container format of the file as detected, in lower case: for example `wav`, `mp3`, `flac`, `ogg` or `aiff`. On the WebSocket stream, the `format` query parameter.
     */
    public function withFormat(string $format): self
    {
        $self = clone $this;
        $self['format'] = $format;

        return $self;
    }

    /**
     * Sample rate the audio was read at, in Hz. It is the file's own rate from 8000 to 48000, and 24000 for files resampled from a rate outside that range.
     */
    public function withSampleRate(int $sampleRate): self
    {
        $self = clone $this;
        $self['sampleRate'] = $sampleRate;

        return $self;
    }
}
