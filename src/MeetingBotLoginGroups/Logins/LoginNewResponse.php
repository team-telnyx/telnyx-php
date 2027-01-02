<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\Logins;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type MeetingBotLoginShape from \Telnyx\MeetingBotLoginGroups\Logins\MeetingBotLogin
 *
 * @phpstan-type LoginNewResponseShape = array{
 *   data: MeetingBotLogin|MeetingBotLoginShape
 * }
 */
final class LoginNewResponse implements BaseModel
{
    /** @use SdkModel<LoginNewResponseShape> */
    use SdkModel;

    /**
     * One bot account in a login group. Passwords, certificates, and private keys are never returned.
     */
    #[Required]
    public MeetingBotLogin $data;

    /**
     * `new LoginNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginNewResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginNewResponse)->withData(...)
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
     * @param MeetingBotLogin|MeetingBotLoginShape $data
     */
    public static function with(MeetingBotLogin|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * One bot account in a login group. Passwords, certificates, and private keys are never returned.
     *
     * @param MeetingBotLogin|MeetingBotLoginShape $data
     */
    public function withData(MeetingBotLogin|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
