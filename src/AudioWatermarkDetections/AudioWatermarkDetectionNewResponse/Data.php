<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse;

use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data\Audio;
use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data\Channel;
use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data\Confidence;
use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data\RecordType;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * The result of one watermark detection.
 *
 * @phpstan-import-type AudioShape from \Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data\Audio
 * @phpstan-import-type ChannelShape from \Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data\Channel
 *
 * @phpstan-type DataShape = array{
 *   id: string,
 *   audio: Audio|AudioShape,
 *   channels: list<Channel|ChannelShape>,
 *   confidence: Confidence|value-of<Confidence>,
 *   createdAt: \DateTimeInterface,
 *   recordType: RecordType|value-of<RecordType>,
 *   watermarkDetected: bool,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Unique identifier of this detection. Detections are not stored, so it cannot be retrieved later; quote it when you contact support.
     */
    #[Required]
    public string $id;

    /**
     * What was read.
     */
    #[Required]
    public Audio $audio;

    /**
     * The result for each channel of the audio, in channel order.
     *
     * @var list<Channel> $channels
     */
    #[Required(list: Channel::class)]
    public array $channels;

    /**
     * How much to rely on `watermark_detected`. When a watermark was detected, the confidence of the best channel; otherwise the confidence of the least certain channel.
     *
     * - `high`: the watermark read directly; or no watermark and no sign of one in at least 20 seconds of audio, or in a channel of digital silence.
     * - `medium`: the watermark read only after a wider search, for example after skipping unmarked stretches; or no watermark and no sign of one in less than 20 seconds of audio.
     * - `low`: no watermark could be read, but the audio shows signs of one (for example, marked audio too damaged by compression to read); or less than 2 seconds of audio.
     *
     * @var value-of<Confidence> $confidence
     */
    #[Required(enum: Confidence::class)]
    public string $confidence;

    /**
     * ISO 8601 timestamp of the detection, in UTC with millisecond precision.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * `true` when the Telnyx TTS watermark was read on at least one channel. A `true` result is very unlikely to be wrong: the watermark carries a checksum that must match. `false` means no watermark was read; it does not prove the audio is not synthetic.
     */
    #[Required('watermark_detected')]
    public bool $watermarkDetected;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   id: ...,
     *   audio: ...,
     *   channels: ...,
     *   confidence: ...,
     *   createdAt: ...,
     *   recordType: ...,
     *   watermarkDetected: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withID(...)
     *   ->withAudio(...)
     *   ->withChannels(...)
     *   ->withConfidence(...)
     *   ->withCreatedAt(...)
     *   ->withRecordType(...)
     *   ->withWatermarkDetected(...)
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
     *
     * @param Audio|AudioShape $audio
     * @param list<Channel|ChannelShape> $channels
     * @param Confidence|value-of<Confidence> $confidence
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $id,
        Audio|array $audio,
        array $channels,
        Confidence|string $confidence,
        \DateTimeInterface $createdAt,
        RecordType|string $recordType,
        bool $watermarkDetected,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['audio'] = $audio;
        $self['channels'] = $channels;
        $self['confidence'] = $confidence;
        $self['createdAt'] = $createdAt;
        $self['recordType'] = $recordType;
        $self['watermarkDetected'] = $watermarkDetected;

        return $self;
    }

    /**
     * Unique identifier of this detection. Detections are not stored, so it cannot be retrieved later; quote it when you contact support.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * What was read.
     *
     * @param Audio|AudioShape $audio
     */
    public function withAudio(Audio|array $audio): self
    {
        $self = clone $this;
        $self['audio'] = $audio;

        return $self;
    }

    /**
     * The result for each channel of the audio, in channel order.
     *
     * @param list<Channel|ChannelShape> $channels
     */
    public function withChannels(array $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * How much to rely on `watermark_detected`. When a watermark was detected, the confidence of the best channel; otherwise the confidence of the least certain channel.
     *
     * - `high`: the watermark read directly; or no watermark and no sign of one in at least 20 seconds of audio, or in a channel of digital silence.
     * - `medium`: the watermark read only after a wider search, for example after skipping unmarked stretches; or no watermark and no sign of one in less than 20 seconds of audio.
     * - `low`: no watermark could be read, but the audio shows signs of one (for example, marked audio too damaged by compression to read); or less than 2 seconds of audio.
     *
     * @param Confidence|value-of<Confidence> $confidence
     */
    public function withConfidence(Confidence|string $confidence): self
    {
        $self = clone $this;
        $self['confidence'] = $confidence;

        return $self;
    }

    /**
     * ISO 8601 timestamp of the detection, in UTC with millisecond precision.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Identifies the type of the resource.
     *
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * `true` when the Telnyx TTS watermark was read on at least one channel. A `true` result is very unlikely to be wrong: the watermark carries a checksum that must match. `false` means no watermark was read; it does not prove the audio is not synthetic.
     */
    public function withWatermarkDetected(bool $watermarkDetected): self
    {
        $self = clone $this;
        $self['watermarkDetected'] = $watermarkDetected;

        return $self;
    }
}
