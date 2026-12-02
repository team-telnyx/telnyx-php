<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamDecision\Decision;
use Telnyx\Iam\IamDecision\RecordType;

/**
 * @phpstan-type IamDecisionShape = array{
 *   action: string,
 *   allowedRoleIDs: list<string>,
 *   decision: Decision|value-of<Decision>,
 *   deniedRoleIDs: list<string>,
 *   detail: string,
 *   reason: string,
 *   recordType: RecordType|value-of<RecordType>,
 * }
 */
final class IamDecision implements BaseModel
{
    /** @use SdkModel<IamDecisionShape> */
    use SdkModel;

    /**
     * The action decided.
     */
    #[Required]
    public string $action;

    /**
     * The roles with an allow statement for the action.
     *
     * @var list<string> $allowedRoleIDs
     */
    #[Required('allowed_role_ids', list: 'string')]
    public array $allowedRoleIDs;

    /**
     * `allow` or `deny`, or `not_iam_managed` when IAM does not decide the request: the organization has not enabled IAM, or the principal is the organization owner.
     *
     * @var value-of<Decision> $decision
     */
    #[Required(enum: Decision::class)]
    public string $decision;

    /**
     * The roles with a deny statement for the action. A deny wins, so both lists are filled when roles conflict.
     *
     * @var list<string> $deniedRoleIDs
     */
    #[Required('denied_role_ids', list: 'string')]
    public array $deniedRoleIDs;

    /**
     * The reason, in words.
     */
    #[Required]
    public string $detail;

    /**
     * Why, as a code. `action_allowed` when the action is allowed, `action_denied` when a role denies it, and `action_not_granted` when no role allows it. `guardrail_denied` when a statement of the organization's guardrail denies it, and `guardrail_not_allowed` when the guardrail has statements and none allows it. The guardrail applies to the organization owner too. `iam_disabled` when the organization has not enabled IAM, and `organization_owner` when the principal is the organization owner, who holds no roles.
     */
    #[Required]
    public string $reason;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * `new IamDecision()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamDecision::with(
     *   action: ...,
     *   allowedRoleIDs: ...,
     *   decision: ...,
     *   deniedRoleIDs: ...,
     *   detail: ...,
     *   reason: ...,
     *   recordType: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamDecision)
     *   ->withAction(...)
     *   ->withAllowedRoleIDs(...)
     *   ->withDecision(...)
     *   ->withDeniedRoleIDs(...)
     *   ->withDetail(...)
     *   ->withReason(...)
     *   ->withRecordType(...)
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
     * @param list<string> $allowedRoleIDs
     * @param Decision|value-of<Decision> $decision
     * @param list<string> $deniedRoleIDs
     * @param RecordType|value-of<RecordType> $recordType
     */
    public static function with(
        string $action,
        array $allowedRoleIDs,
        Decision|string $decision,
        array $deniedRoleIDs,
        string $detail,
        string $reason,
        RecordType|string $recordType,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['allowedRoleIDs'] = $allowedRoleIDs;
        $self['decision'] = $decision;
        $self['deniedRoleIDs'] = $deniedRoleIDs;
        $self['detail'] = $detail;
        $self['reason'] = $reason;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * The action decided.
     */
    public function withAction(string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * The roles with an allow statement for the action.
     *
     * @param list<string> $allowedRoleIDs
     */
    public function withAllowedRoleIDs(array $allowedRoleIDs): self
    {
        $self = clone $this;
        $self['allowedRoleIDs'] = $allowedRoleIDs;

        return $self;
    }

    /**
     * `allow` or `deny`, or `not_iam_managed` when IAM does not decide the request: the organization has not enabled IAM, or the principal is the organization owner.
     *
     * @param Decision|value-of<Decision> $decision
     */
    public function withDecision(Decision|string $decision): self
    {
        $self = clone $this;
        $self['decision'] = $decision;

        return $self;
    }

    /**
     * The roles with a deny statement for the action. A deny wins, so both lists are filled when roles conflict.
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
     * The reason, in words.
     */
    public function withDetail(string $detail): self
    {
        $self = clone $this;
        $self['detail'] = $detail;

        return $self;
    }

    /**
     * Why, as a code. `action_allowed` when the action is allowed, `action_denied` when a role denies it, and `action_not_granted` when no role allows it. `guardrail_denied` when a statement of the organization's guardrail denies it, and `guardrail_not_allowed` when the guardrail has statements and none allows it. The guardrail applies to the organization owner too. `iam_disabled` when the organization has not enabled IAM, and `organization_owner` when the principal is the organization owner, who holds no roles.
     */
    public function withReason(string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * Identifies the type of the resource.
     *
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }
}
