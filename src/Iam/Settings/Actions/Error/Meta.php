<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions\Error;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type MetaShape = array{
 *   deniedRoleIDs?: list<string>|null, url?: string|null
 * }
 */
final class Meta implements BaseModel
{
    /** @use SdkModel<MetaShape> */
    use SdkModel;

    /**
     * The granted roles whose deny statements refused the request, when a role refused it.
     *
     * @var list<string>|null $deniedRoleIDs
     */
    #[Optional('denied_role_ids', list: 'string')]
    public ?array $deniedRoleIDs;

    /**
     * The documentation page for the error code.
     */
    #[Optional]
    public ?string $url;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $deniedRoleIDs
     */
    public static function with(
        ?array $deniedRoleIDs = null,
        ?string $url = null
    ): self {
        $self = new self;

        null !== $deniedRoleIDs && $self['deniedRoleIDs'] = $deniedRoleIDs;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * The granted roles whose deny statements refused the request, when a role refused it.
     *
     * @param list<string> $deniedRoleIDs
     */
    public function withDeniedRoleIDs(array $deniedRoleIDs): self
    {
        $self = clone $this;
        $self['deniedRoleIDs'] = $deniedRoleIDs;

        return $self;
    }

    /**
     * The documentation page for the error code.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
