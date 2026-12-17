<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type MeetingBotLoginGroupShape from \Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroup
 *
 * @phpstan-type MeetingBotLoginGroupResponseShape = array{
 *   data: MeetingBotLoginGroup|MeetingBotLoginGroupShape
 * }
 */
final class MeetingBotLoginGroupResponse implements BaseModel
{
    /** @use SdkModel<MeetingBotLoginGroupResponseShape> */
    use SdkModel;

    #[Required]
    public MeetingBotLoginGroup $data;

    /**
     * `new MeetingBotLoginGroupResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingBotLoginGroupResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingBotLoginGroupResponse)->withData(...)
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
     * @param MeetingBotLoginGroup|MeetingBotLoginGroupShape $data
     */
    public static function with(MeetingBotLoginGroup|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param MeetingBotLoginGroup|MeetingBotLoginGroupShape $data
     */
    public function withData(MeetingBotLoginGroup|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
