<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Changes a role's name, its description, or both. A field left out keeps its value. What a role allows is changed through its statements.
 *
 * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\RolesService::update()
 *
 * @phpstan-type RoleUpdateParamsShape = array{
 *   description?: string|null, name?: string|null
 * }
 */
final class RoleUpdateParams implements BaseModel
{
    /** @use SdkModel<RoleUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The role's new description.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * The role's new name, unique in the organization without regard to case.
     */
    #[Optional]
    public ?string $name;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string|Omitted|null $description = Omitted::VALUE,
        ?string $name = null
    ): self {
        $self = new self;

        Omitted::VALUE !== $description && $self['description'] = $description;
        null !== $name && $self['name'] = $name;

        return $self;
    }

    /**
     * The role's new description.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The role's new name, unique in the organization without regard to case.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
