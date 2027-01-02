<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams\Platform;

/**
 * Create an empty group of bot accounts for one meeting platform. Add accounts with [Add a login](/api-reference/meeting-bot-login-groups/add-a-login), then reference the group in `sign_in.login_group_id` when creating a meeting session. An account can hold up to 50 login groups.
 *
 * @see Telnyx\Services\MeetingBotLoginGroupsService::create()
 *
 * @phpstan-type MeetingBotLoginGroupCreateParamsShape = array{
 *   name: string, platform: Platform|value-of<Platform>
 * }
 */
final class MeetingBotLoginGroupCreateParams implements BaseModel
{
    /** @use SdkModel<MeetingBotLoginGroupCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Letters, digits, spaces, and underscores, with at least one letter or digit. Unique per platform within the account.
     */
    #[Required]
    public string $name;

    /** @var value-of<Platform> $platform */
    #[Required(enum: Platform::class)]
    public string $platform;

    /**
     * `new MeetingBotLoginGroupCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingBotLoginGroupCreateParams::with(name: ..., platform: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingBotLoginGroupCreateParams)->withName(...)->withPlatform(...)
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
     * @param Platform|value-of<Platform> $platform
     */
    public static function with(string $name, Platform|string $platform): self
    {
        $self = new self;

        $self['name'] = $name;
        $self['platform'] = $platform;

        return $self;
    }

    /**
     * Letters, digits, spaces, and underscores, with at least one letter or digit. Unique per platform within the account.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param Platform|value-of<Platform> $platform
     */
    public function withPlatform(Platform|string $platform): self
    {
        $self = clone $this;
        $self['platform'] = $platform;

        return $self;
    }
}
