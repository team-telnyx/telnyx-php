<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionDeleteTranscriptResponse\Data;

/**
 * @phpstan-import-type DataShape from \Telnyx\MeetingSessions\MeetingSessionDeleteTranscriptResponse\Data
 *
 * @phpstan-type MeetingSessionDeleteTranscriptResponseShape = array{
 *   data: Data|DataShape
 * }
 */
final class MeetingSessionDeleteTranscriptResponse implements BaseModel
{
    /** @use SdkModel<MeetingSessionDeleteTranscriptResponseShape> */
    use SdkModel;

    #[Required]
    public Data $data;

    /**
     * `new MeetingSessionDeleteTranscriptResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingSessionDeleteTranscriptResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingSessionDeleteTranscriptResponse)->withData(...)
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
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
