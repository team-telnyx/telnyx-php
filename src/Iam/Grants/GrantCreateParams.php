<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Grants\GrantCreateParams\PrincipalType;

/**
 * Grants a role to a user, a service account, or a Mission Control organization group of the organization. A principal can hold at most 10 roles, and the organization owner cannot hold grants. Groups and their active members sync from Mission Control every five minutes, keeping their Mission Control UUIDs.
 *
 * Its action is `iam_grants.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\GrantsService::create()
 *
 * @phpstan-type GrantCreateParamsShape = array{
 *   principalID: string,
 *   principalType: PrincipalType|value-of<PrincipalType>,
 *   roleID: string,
 * }
 */
final class GrantCreateParams implements BaseModel
{
    /** @use SdkModel<GrantCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The ID of the user, service account, or Mission Control organization group (UUID from `GET /v2/organizations/groups`), in lower case as the API returns it.
     */
    #[Required('principal_id')]
    public string $principalID;

    /**
     * Whether the principal is a user, a service account, or a group.
     *
     * @var value-of<PrincipalType> $principalType
     */
    #[Required('principal_type', enum: PrincipalType::class)]
    public string $principalType;

    /**
     * The role to grant, one of the organization's roles.
     */
    #[Required('role_id')]
    public string $roleID;

    /**
     * `new GrantCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GrantCreateParams::with(principalID: ..., principalType: ..., roleID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GrantCreateParams)
     *   ->withPrincipalID(...)
     *   ->withPrincipalType(...)
     *   ->withRoleID(...)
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
     * @param PrincipalType|value-of<PrincipalType> $principalType
     */
    public static function with(
        string $principalID,
        PrincipalType|string $principalType,
        string $roleID
    ): self {
        $self = new self;

        $self['principalID'] = $principalID;
        $self['principalType'] = $principalType;
        $self['roleID'] = $roleID;

        return $self;
    }

    /**
     * The ID of the user, service account, or Mission Control organization group (UUID from `GET /v2/organizations/groups`), in lower case as the API returns it.
     */
    public function withPrincipalID(string $principalID): self
    {
        $self = clone $this;
        $self['principalID'] = $principalID;

        return $self;
    }

    /**
     * Whether the principal is a user, a service account, or a group.
     *
     * @param PrincipalType|value-of<PrincipalType> $principalType
     */
    public function withPrincipalType(PrincipalType|string $principalType): self
    {
        $self = clone $this;
        $self['principalType'] = $principalType;

        return $self;
    }

    /**
     * The role to grant, one of the organization's roles.
     */
    public function withRoleID(string $roleID): self
    {
        $self = clone $this;
        $self['roleID'] = $roleID;

        return $self;
    }
}
