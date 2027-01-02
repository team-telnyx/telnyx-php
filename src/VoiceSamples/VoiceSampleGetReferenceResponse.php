<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse\Data;

/**
 * Response envelope for a voice sample reference preview.
 *
 * @phpstan-import-type DataShape from \Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse\Data
 *
 * @phpstan-type VoiceSampleGetReferenceResponseShape = array{
 *   data?: null|Data|DataShape
 * }
 */
final class VoiceSampleGetReferenceResponse implements BaseModel
{
    /** @use SdkModel<VoiceSampleGetReferenceResponseShape> */
    use SdkModel;

    /**
     * The exact reference audio and transcript a voice clone with this model would use.
     */
    #[Optional]
    public ?Data $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Data|DataShape|null $data
     */
    public static function with(Data|array|null $data = null): self
    {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * The exact reference audio and transcript a voice clone with this model would use.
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
