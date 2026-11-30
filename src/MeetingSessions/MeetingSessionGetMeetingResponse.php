<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data;

/**
 * @phpstan-import-type DataShape from \Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse\Data
 *
 * @phpstan-type MeetingSessionGetMeetingResponseShape = array{
 *   data: Data|DataShape
 * }
 */
final class MeetingSessionGetMeetingResponse implements BaseModel
{
    /** @use SdkModel<MeetingSessionGetMeetingResponseShape> */
    use SdkModel;

    /**
     * Meeting title and timing for a session, with the participants seen in the meeting and their join and leave events. The transcript is not included.
     */
    #[Required]
    public Data $data;

    /**
     * `new MeetingSessionGetMeetingResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingSessionGetMeetingResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingSessionGetMeetingResponse)->withData(...)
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
     * Meeting title and timing for a session, with the participants seen in the meeting and their join and leave events. The transcript is not included.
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
