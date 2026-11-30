<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamExplainParams\PrincipalType;

/**
 * Returns what IAM decides for one action and one user or service account of the organization, from the principal's current grants, with the roles behind the decision. Nothing is changed.
 *
 * The action is an exact action ID, and a wildcard or an unknown action answers `422`. Explain decides for the principal, not for a credential, so it does not apply an API key's scope. For a user other than the owner and one of the seven actions a signed-in user always keeps, it answers `allow` whether or not IAM is enabled. Explain does not check that the principal exists, so an unknown ID is decided like a principal without grants.
 *
 * Only the organization owner can call this endpoint. Its action is `iam.explain`. Other users and service account tokens get `403`.
 *
 * @see Telnyx\Services\IamService::explain()
 *
 * @phpstan-type IamExplainParamsShape = array{
 *   action: string,
 *   principalID: string,
 *   principalType: PrincipalType|value-of<PrincipalType>,
 * }
 */
final class IamExplainParams implements BaseModel
{
    /** @use SdkModel<IamExplainParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * An exact action ID from the catalog. A wildcard is refused.
     */
    #[Required]
    public string $action;

    /**
     * The ID of the user or service account to decide for.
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
     * `new IamExplainParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamExplainParams::with(action: ..., principalID: ..., principalType: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamExplainParams)
     *   ->withAction(...)
     *   ->withPrincipalID(...)
     *   ->withPrincipalType(...)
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
        string $action,
        string $principalID,
        PrincipalType|string $principalType
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['principalID'] = $principalID;
        $self['principalType'] = $principalType;

        return $self;
    }

    /**
     * An exact action ID from the catalog. A wildcard is refused.
     */
    public function withAction(string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * The ID of the user or service account to decide for.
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
}
