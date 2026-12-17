<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\SignIn\Mode;

/**
 * Join as one of the accounts in a login group owned by the authenticated account, instead of as an anonymous guest. Google Meet and Teams only. The bot uses the account's own display name and picture; `bot_name` is not shown. A signed-in bot never falls back to joining as a guest: when its sign-in fails, the session fails with `failure_reason` `join_failed`. See [Signed-in bots](/docs/meeting/join-meeting/signed-in-bots).
 *
 * @phpstan-type SignInShape = array{
 *   loginGroupID: string, mode?: null|Mode|value-of<Mode>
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

    /**
     * `only_if_required` joins as a guest first and signs in only when the meeting requires an account. `always` signs in before the first join attempt, which adds join time.
     *
     * @var value-of<Mode>|null $mode
     */
    #[Optional(enum: Mode::class)]
    public ?string $mode;

    /**
     * `new SignIn()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SignIn::with(loginGroupID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SignIn)->withLoginGroupID(...)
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
     * @param Mode|value-of<Mode>|null $mode
     */
    public static function with(
        string $loginGroupID,
        Mode|string|null $mode = null
    ): self {
        $self = new self;

        $self['loginGroupID'] = $loginGroupID;

        null !== $mode && $self['mode'] = $mode;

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
     * `only_if_required` joins as a guest first and signs in only when the meeting requires an account. `always` signs in before the first join attempt, which adds join time.
     *
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }
}
