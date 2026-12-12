<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamSimulateParams\PrincipalType;
use Telnyx\Iam\IamSimulateParams\Request;

/**
 * Decides a list of requests for a user or a service account as if it held exactly the given roles instead of its current grants, whether or not the organization has enabled IAM. Nothing is changed, so this is how a role is tested before it is granted. One decision comes back per request, in the same order.
 *
 * A simulate names 1 to 10 roles of the organization and 1 to 50 requests, each an exact action ID. A role of another organization, a wildcard, or an unknown action answers `422`. Simulate decides from the given roles only, so it applies neither an API key's scope nor the actions a signed-in user always keeps. It applies the organization's guardrail whether or not IAM is enabled, to the owner too. The organization owner holds no roles, so the given roles do not change the owner's decisions.
 *
 * Its action is `iam.simulate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\IamService::simulate()
 *
 * @phpstan-import-type RequestShape from \Telnyx\Iam\IamSimulateParams\Request
 *
 * @phpstan-type IamSimulateParamsShape = array{
 *   principalID: string,
 *   principalType: PrincipalType|value-of<PrincipalType>,
 *   requests: list<Request|RequestShape>,
 *   withRoleIDs: list<string>,
 * }
 */
final class IamSimulateParams implements BaseModel
{
    /** @use SdkModel<IamSimulateParamsShape> */
    use SdkModel;
    use SdkParams;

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
     * The requests to decide.
     *
     * @var list<Request> $requests
     */
    #[Required(list: Request::class)]
    public array $requests;

    /**
     * The roles of the organization to decide with, in place of the principal's grants. Duplicates are removed.
     *
     * @var list<string> $withRoleIDs
     */
    #[Required('with_role_ids', list: 'string')]
    public array $withRoleIDs;

    /**
     * `new IamSimulateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamSimulateParams::with(
     *   principalID: ..., principalType: ..., requests: ..., withRoleIDs: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamSimulateParams)
     *   ->withPrincipalID(...)
     *   ->withPrincipalType(...)
     *   ->withRequests(...)
     *   ->withWithRoleIDs(...)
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
     * @param list<Request|RequestShape> $requests
     * @param list<string> $withRoleIDs
     */
    public static function with(
        string $principalID,
        PrincipalType|string $principalType,
        array $requests,
        array $withRoleIDs,
    ): self {
        $self = new self;

        $self['principalID'] = $principalID;
        $self['principalType'] = $principalType;
        $self['requests'] = $requests;
        $self['withRoleIDs'] = $withRoleIDs;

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
     * The requests to decide.
     *
     * @param list<Request|RequestShape> $requests
     */
    public function withRequests(array $requests): self
    {
        $self = clone $this;
        $self['requests'] = $requests;

        return $self;
    }

    /**
     * The roles of the organization to decide with, in place of the principal's grants. Duplicates are removed.
     *
     * @param list<string> $withRoleIDs
     */
    public function withWithRoleIDs(array $withRoleIDs): self
    {
        $self = clone $this;
        $self['withRoleIDs'] = $withRoleIDs;

        return $self;
    }
}
