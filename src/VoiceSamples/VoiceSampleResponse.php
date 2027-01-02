<?php

declare(strict_types=1);

namespace Telnyx\VoiceSamples;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Response envelope for a single voice sample.
 *
 * @phpstan-import-type VoiceSampleDataShape from \Telnyx\VoiceSamples\VoiceSampleData
 *
 * @phpstan-type VoiceSampleResponseShape = array{
 *   data?: null|VoiceSampleData|VoiceSampleDataShape
 * }
 */
final class VoiceSampleResponse implements BaseModel
{
    /** @use SdkModel<VoiceSampleResponseShape> */
    use SdkModel;

    /**
     * A reusable reference recording for voice cloning.
     */
    #[Optional]
    public ?VoiceSampleData $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param VoiceSampleData|VoiceSampleDataShape|null $data
     */
    public static function with(VoiceSampleData|array|null $data = null): self
    {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * A reusable reference recording for voice cloning.
     *
     * @param VoiceSampleData|VoiceSampleDataShape $data
     */
    public function withData(VoiceSampleData|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
