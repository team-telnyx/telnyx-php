<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingBotLoginGroups\Logins\MeetingBotLogin;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroup\Platform;

/**
 * @phpstan-import-type MeetingBotLoginShape from \Telnyx\MeetingBotLoginGroups\Logins\MeetingBotLogin
 *
 * @phpstan-type MeetingBotLoginGroupShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   logins: list<MeetingBotLogin|MeetingBotLoginShape>,
 *   name: string,
 *   platform: Platform|value-of<Platform>,
 * }
 */
final class MeetingBotLoginGroup implements BaseModel
{
    /** @use SdkModel<MeetingBotLoginGroupShape> */
    use SdkModel;

    /**
     * Login group ID: `blg_` followed by 16 letters or digits.
     */
    #[Required]
    public string $id;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /** @var list<MeetingBotLogin> $logins */
    #[Required(list: MeetingBotLogin::class)]
    public array $logins;

    /**
     * Group name, unique per platform within the account.
     */
    #[Required]
    public string $name;

    /**
     * The meeting platform the group's accounts sign in to.
     *
     * @var value-of<Platform> $platform
     */
    #[Required(enum: Platform::class)]
    public string $platform;

    /**
     * `new MeetingBotLoginGroup()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingBotLoginGroup::with(
     *   id: ..., createdAt: ..., logins: ..., name: ..., platform: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingBotLoginGroup)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withLogins(...)
     *   ->withName(...)
     *   ->withPlatform(...)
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
     * @param list<MeetingBotLogin|MeetingBotLoginShape> $logins
     * @param Platform|value-of<Platform> $platform
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        array $logins,
        string $name,
        Platform|string $platform,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['logins'] = $logins;
        $self['name'] = $name;
        $self['platform'] = $platform;

        return $self;
    }

    /**
     * Login group ID: `blg_` followed by 16 letters or digits.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param list<MeetingBotLogin|MeetingBotLoginShape> $logins
     */
    public function withLogins(array $logins): self
    {
        $self = clone $this;
        $self['logins'] = $logins;

        return $self;
    }

    /**
     * Group name, unique per platform within the account.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The meeting platform the group's accounts sign in to.
     *
     * @param Platform|value-of<Platform> $platform
     */
    public function withPlatform(Platform|string $platform): self
    {
        $self = clone $this;
        $self['platform'] = $platform;

        return $self;
    }
}
