<?php

declare(strict_types=1);

namespace Telnyx\AudioWatermarkDetections;

use Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DataShape from \Telnyx\AudioWatermarkDetections\AudioWatermarkDetectionNewResponse\Data
 *
 * @phpstan-type AudioWatermarkDetectionNewResponseShape = array{
 *   data: Data|DataShape
 * }
 */
final class AudioWatermarkDetectionNewResponse implements BaseModel
{
    /** @use SdkModel<AudioWatermarkDetectionNewResponseShape> */
    use SdkModel;

    /**
     * The result of one watermark detection.
     */
    #[Required]
    public Data $data;

    /**
     * `new AudioWatermarkDetectionNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AudioWatermarkDetectionNewResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AudioWatermarkDetectionNewResponse)->withData(...)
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
     * @param Data|DataShape $data
     */
    public static function with(Data|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * The result of one watermark detection.
     *
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
