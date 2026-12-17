<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\Logins;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Remove one bot account from a login group.
 *
 * @see Telnyx\Services\MeetingBotLoginGroups\LoginsService::delete()
 *
 * @phpstan-type LoginDeleteParamsShape = array{id: string}
 */
final class LoginDeleteParams implements BaseModel
{
    /** @use SdkModel<LoginDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * `new LoginDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginDeleteParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginDeleteParams)->withID(...)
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
     */
    public static function with(string $id): self
    {
        $self = new self;

        $self['id'] = $id;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }
}
