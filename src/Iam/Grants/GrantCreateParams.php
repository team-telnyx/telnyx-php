<?php

declare(strict_types=1);

namespace Telnyx\Iam\Grants;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\Grants\GrantCreateParams\PrincipalType;

/**
 * Gives one of the organization's roles to a user or a service account of the organization. A grant cannot name the organization owner, who holds no roles. A principal holds at most 10 grants, and a role it already holds cannot be granted again. Once the organization has enabled IAM, the granted roles decide what the principal may do. A change applies to new requests within five seconds.
 *
 * Only the organization owner can call this endpoint. Its action is `iam_grants.create`. Other users and service account tokens get `403`.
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
     * The ID of a user of the organization other than the owner, as the Organization Users API returns it, or the ID of a service account of the organization. Send it in lower case, as the API returns it.
     */
    #[Required('principal_id')]
    public string $principalID;

    /**
     * Whether the principal is a user or a service account.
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
     * The ID of a user of the organization other than the owner, as the Organization Users API returns it, or the ID of a service account of the organization. Send it in lower case, as the API returns it.
     */
    public function withPrincipalID(string $principalID): self
    {
        $self = clone $this;
        $self['principalID'] = $principalID;

        return $self;
    }

    /**
     * Whether the principal is a user or a service account.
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
