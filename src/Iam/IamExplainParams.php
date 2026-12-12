<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\Iam\IamExplainParams\AuthMethod;
use Telnyx\Iam\IamExplainParams\PrincipalType;

/**
 * Returns what IAM decides for one action and one user or service account of the organization, from the principal's current grants, with the roles behind the decision. Nothing is changed.
 *
 * The action is an exact action ID, and a wildcard or an unknown action answers `422`. Explain decides for the principal, not for a credential, so it does not apply an API key's scope. While the organization has enabled IAM, explain applies the organization's guardrail, to the owner too. For a user other than the owner and one of the seven actions a signed-in user always keeps, it answers `allow` whether or not IAM is enabled. Explain does not check that the principal exists, so an unknown ID is decided like a principal without grants.
 *
 * Its action is `iam.explain`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\IamService::explain()
 *
 * @phpstan-type IamExplainParamsShape = array{
 *   action: string,
 *   authMethod: AuthMethod|value-of<AuthMethod>,
 *   principalID: string,
 *   principalType: PrincipalType|value-of<PrincipalType>,
 *   ip?: string|null,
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
     * Authentication method of the hypothetical request. Actual API-key scopes are not evaluated.
     *
     * @var value-of<AuthMethod> $authMethod
     */
    #[Required('auth_method', enum: AuthMethod::class)]
    public string $authMethod;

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
     * The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     */
    #[Optional(nullable: true)]
    public ?string $ip;

    /**
     * `new IamExplainParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamExplainParams::with(
     *   action: ..., authMethod: ..., principalID: ..., principalType: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamExplainParams)
     *   ->withAction(...)
     *   ->withAuthMethod(...)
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
     * @param AuthMethod|value-of<AuthMethod> $authMethod
     * @param PrincipalType|value-of<PrincipalType> $principalType
     */
    public static function with(
        string $action,
        AuthMethod|string $authMethod,
        string $principalID,
        PrincipalType|string $principalType,
        string|Omitted|null $ip = Omitted::VALUE,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['authMethod'] = $authMethod;
        $self['principalID'] = $principalID;
        $self['principalType'] = $principalType;

        Omitted::VALUE !== $ip && $self['ip'] = $ip;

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
     * Authentication method of the hypothetical request. Actual API-key scopes are not evaluated.
     *
     * @param AuthMethod|value-of<AuthMethod> $authMethod
     */
    public function withAuthMethod(AuthMethod|string $authMethod): self
    {
        $self = clone $this;
        $self['authMethod'] = $authMethod;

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

    /**
     * The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     */
    public function withIP(?string $ip): self
    {
        $self = clone $this;
        $self['ip'] = $ip;

        return $self;
    }
}
