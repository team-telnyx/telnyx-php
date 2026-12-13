<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Creates a role with a name and an optional description. The name must be unique in the organization, without regard to case. A new role allows nothing until it has a statement. Add statements with `POST /v2/iam/roles/{role_id}/statements`, and give the role to users and service accounts with `POST /v2/iam/grants`.
 *
 * Its action is `iam_roles.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\RolesService::create()
 *
 * @phpstan-type RoleCreateParamsShape = array{
 *   name: string, description?: string|null
 * }
 */
final class RoleCreateParams implements BaseModel
{
    /** @use SdkModel<RoleCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The role's name, unique in the organization without regard to case.
     */
    #[Required]
    public string $name;

    /**
     * What the role is for.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * `new RoleCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RoleCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RoleCreateParams)->withName(...)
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
    public static function with(
        string $name,
        string|Omitted|null $description = Omitted::VALUE
    ): self {
        $self = new self;

        $self['name'] = $name;

        Omitted::VALUE !== $description && $self['description'] = $description;

        return $self;
    }

    /**
     * The role's name, unique in the organization without regard to case.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * What the role is for.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }
}
