<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type ChannelShape = array{channel: int, watermarkDetected: bool}
 */
final class Channel implements BaseModel
{
    /** @use SdkModel<ChannelShape> */
    use SdkModel;

    /**
     * Zero-based channel index.
     */
    #[Required]
    public int $channel;

    /**
     * `true` when the watermark was read on this channel.
     */
    #[Required('watermark_detected')]
    public bool $watermarkDetected;

    /**
     * `new Channel()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Channel::with(channel: ..., watermarkDetected: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Channel)->withChannel(...)->withWatermarkDetected(...)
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
    public static function with(int $channel, bool $watermarkDetected): self
    {
        $self = new self;

        $self['channel'] = $channel;
        $self['watermarkDetected'] = $watermarkDetected;

        return $self;
    }

    /**
     * Zero-based channel index.
     */
    public function withChannel(int $channel): self
    {
        $self = clone $this;
        $self['channel'] = $channel;

        return $self;
    }

    /**
     * `true` when the watermark was read on this channel.
     */
    public function withWatermarkDetected(bool $watermarkDetected): self
    {
        $self = clone $this;
        $self['watermarkDetected'] = $watermarkDetected;

        return $self;
    }
}
