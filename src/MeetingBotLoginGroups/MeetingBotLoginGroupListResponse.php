<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type MeetingBotLoginGroupShape from \Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroup
 *
 * @phpstan-type MeetingBotLoginGroupListResponseShape = array{
 *   data: list<MeetingBotLoginGroup|MeetingBotLoginGroupShape>
 * }
 */
final class MeetingBotLoginGroupListResponse implements BaseModel
{
    /** @use SdkModel<MeetingBotLoginGroupListResponseShape> */
    use SdkModel;

    /** @var list<MeetingBotLoginGroup> $data */
    #[Required(list: MeetingBotLoginGroup::class)]
    public array $data;

    /**
     * `new MeetingBotLoginGroupListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingBotLoginGroupListResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingBotLoginGroupListResponse)->withData(...)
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
     * @param list<MeetingBotLoginGroup|MeetingBotLoginGroupShape> $data
     */
    public static function with(array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param list<MeetingBotLoginGroup|MeetingBotLoginGroupShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
