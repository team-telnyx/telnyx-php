<?php

declare(strict_types=1);

namespace Telnyx\Iam\Roles\Statements;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Deletes one statement from a role. A role without statements allows nothing.
 *
 * Its action is `iam_roles.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\Roles\StatementsService::delete()
 *
 * @phpstan-type StatementDeleteParamsShape = array{roleID: string}
 */
final class StatementDeleteParams implements BaseModel
{
    /** @use SdkModel<StatementDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $roleID;

    /**
     * `new StatementDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StatementDeleteParams::with(roleID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StatementDeleteParams)->withRoleID(...)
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
    public static function with(string $roleID): self
    {
        $self = new self;

        $self['roleID'] = $roleID;

        return $self;
    }

    public function withRoleID(string $roleID): self
    {
        $self = clone $this;
        $self['roleID'] = $roleID;

        return $self;
    }
}
