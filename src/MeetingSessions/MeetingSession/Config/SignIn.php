<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSession\Config;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSession\Config\SignIn\Mode;

/**
 * The sign-in settings frozen at creation: the login group reference and the applied mode. Account addresses and secrets are never returned.
 *
 * @phpstan-type SignInShape = array{
 *   loginGroupID: string, mode: Mode|value-of<Mode>
 * }
 */
final class SignIn implements BaseModel
{
    /** @use SdkModel<SignInShape> */
    use SdkModel;

    /**
     * Login group ID: `blg_` followed by 16 letters or digits.
     */
    #[Required('login_group_id')]
    public string $loginGroupID;

    /** @var value-of<Mode> $mode */
    #[Required(enum: Mode::class)]
    public string $mode;

    /**
     * `new SignIn()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SignIn::with(loginGroupID: ..., mode: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SignIn)->withLoginGroupID(...)->withMode(...)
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
     * @param Mode|value-of<Mode> $mode
     */
    public static function with(string $loginGroupID, Mode|string $mode): self
    {
        $self = new self;

        $self['loginGroupID'] = $loginGroupID;
        $self['mode'] = $mode;

        return $self;
    }

    /**
     * Login group ID: `blg_` followed by 16 letters or digits.
     */
    public function withLoginGroupID(string $loginGroupID): self
    {
        $self = clone $this;
        $self['loginGroupID'] = $loginGroupID;

        return $self;
    }

    /**
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }
}
