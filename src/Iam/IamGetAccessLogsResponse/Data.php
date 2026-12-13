<?php

declare(strict_types=1);

namespace Telnyx\Iam\IamGetAccessLogsResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamGetAccessLogsResponse\Data\Decision;
use Telnyx\Iam\IamGetAccessLogsResponse\Data\RecordType;

/**
 * @phpstan-type DataShape = array{
 *   id: string,
 *   action: string|null,
 *   allowedRoleIDs: list<string>,
 *   credID: string,
 *   credType: string,
 *   decision: Decision|value-of<Decision>,
 *   decisionReason: string,
 *   deniedRoleIDs: list<string>,
 *   ipIngress: string|null,
 *   method: string,
 *   path: string,
 *   recordType: RecordType|value-of<RecordType>,
 *   requestID: string|null,
 *   serviceAccountID: string|null,
 *   timestamp: \DateTimeInterface,
 *   userID: string,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The entry's ID.
     */
    #[Required]
    public string $id;

    /**
     * The action the request's route declares.
     */
    #[Required]
    public ?string $action;

    /**
     * The granted roles with an allow statement for the action.
     *
     * @var list<string> $allowedRoleIDs
     */
    #[Required('allowed_role_ids', list: 'string')]
    public array $allowedRoleIDs;

    /**
     * The ID of the credential the request used.
     */
    #[Required('cred_id')]
    public string $credID;

    /**
     * The kind of credential the request used: `apikey`, `tmptok` for a Mission Control Portal session, `oauth2`, `sat` for a service account token, or `wit` for the token of a workload a service account trusts.
     */
    #[Required('cred_type')]
    public string $credType;

    /**
     * Whether the request was allowed or refused.
     *
     * @var value-of<Decision> $decision
     */
    #[Required(enum: Decision::class)]
    public string $decision;

    /**
     * Why, as a code, such as `action_allowed`, `action_denied`, `action_not_granted`, `credential_scope_required`, `credential_scope_denied`, `credential_scope_not_allowed`, `guardrail_denied`, or `guardrail_not_allowed`.
     */
    #[Required('decision_reason')]
    public string $decisionReason;

    /**
     * The granted roles with a deny statement for the action.
     *
     * @var list<string> $deniedRoleIDs
     */
    #[Required('denied_role_ids', list: 'string')]
    public array $deniedRoleIDs;

    /**
     * The client address Telnyx saw.
     */
    #[Required('ip_ingress')]
    public ?string $ipIngress;

    /**
     * The HTTP method of the request.
     */
    #[Required]
    public string $method;

    /**
     * The path of the request.
     */
    #[Required]
    public string $path;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * The request's `x-request-id`.
     */
    #[Required('request_id')]
    public ?string $requestID;

    /**
     * The service account that sent the request, if any.
     */
    #[Required('service_account_id')]
    public ?string $serviceAccountID;

    /**
     * When the request was decided.
     */
    #[Required]
    public \DateTimeInterface $timestamp;

    /**
     * The user who sent the request. For a request with a service account token, or one sent into a managed organization, this is an organization's ID.
     */
    #[Required('user_id')]
    public string $userID;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(
     *   id: ...,
     *   action: ...,
     *   allowedRoleIDs: ...,
     *   credID: ...,
     *   credType: ...,
     *   decision: ...,
     *   decisionReason: ...,
     *   deniedRoleIDs: ...,
     *   ipIngress: ...,
     *   method: ...,
     *   path: ...,
     *   recordType: ...,
     *   requestID: ...,
     *   serviceAccountID: ...,
     *   timestamp: ...,
     *   userID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withID(...)
     *   ->withAction(...)
     *   ->withAllowedRoleIDs(...)
     *   ->withCredID(...)
     *   ->withCredType(...)
     *   ->withDecision(...)
     *   ->withDecisionReason(...)
     *   ->withDeniedRoleIDs(...)
     *   ->withIPIngress(...)
     *   ->withMethod(...)
     *   ->withPath(...)
     *   ->withRecordType(...)
     *   ->withRequestID(...)
     *   ->withServiceAccountID(...)
     *   ->withTimestamp(...)
     *   ->withUserID(...)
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
        string $id,
        ?string $action,
        array $allowedRoleIDs,
        string $credID,
        string $credType,
        Decision|string $decision,
        string $decisionReason,
        array $deniedRoleIDs,
        ?string $ipIngress,
        string $method,
        string $path,
        RecordType|string $recordType,
        ?string $requestID,
        ?string $serviceAccountID,
        \DateTimeInterface $timestamp,
        string $userID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['action'] = $action;
        $self['allowedRoleIDs'] = $allowedRoleIDs;
        $self['credID'] = $credID;
        $self['credType'] = $credType;
        $self['decision'] = $decision;
        $self['decisionReason'] = $decisionReason;
        $self['deniedRoleIDs'] = $deniedRoleIDs;
        $self['ipIngress'] = $ipIngress;
        $self['method'] = $method;
        $self['path'] = $path;
        $self['recordType'] = $recordType;
        $self['requestID'] = $requestID;
        $self['serviceAccountID'] = $serviceAccountID;
        $self['timestamp'] = $timestamp;
        $self['userID'] = $userID;

        return $self;
    }

    /**
     * The entry's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The action the request's route declares.
     */
    public function withAction(?string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * The granted roles with an allow statement for the action.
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
     * The ID of the credential the request used.
     */
    public function withCredID(string $credID): self
    {
        $self = clone $this;
        $self['credID'] = $credID;

        return $self;
    }

    /**
     * The kind of credential the request used: `apikey`, `tmptok` for a Mission Control Portal session, `oauth2`, `sat` for a service account token, or `wit` for the token of a workload a service account trusts.
     */
    public function withCredType(string $credType): self
    {
        $self = clone $this;
        $self['credType'] = $credType;

        return $self;
    }

    /**
     * Whether the request was allowed or refused.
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
     * Why, as a code, such as `action_allowed`, `action_denied`, `action_not_granted`, `credential_scope_required`, `credential_scope_denied`, `credential_scope_not_allowed`, `guardrail_denied`, or `guardrail_not_allowed`.
     */
    public function withDecisionReason(string $decisionReason): self
    {
        $self = clone $this;
        $self['decisionReason'] = $decisionReason;

        return $self;
    }

    /**
     * The granted roles with a deny statement for the action.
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
     * The client address Telnyx saw.
     */
    public function withIPIngress(?string $ipIngress): self
    {
        $self = clone $this;
        $self['ipIngress'] = $ipIngress;

        return $self;
    }

    /**
     * The HTTP method of the request.
     */
    public function withMethod(string $method): self
    {
        $self = clone $this;
        $self['method'] = $method;

        return $self;
    }

    /**
     * The path of the request.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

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

    /**
     * The request's `x-request-id`.
     */
    public function withRequestID(?string $requestID): self
    {
        $self = clone $this;
        $self['requestID'] = $requestID;

        return $self;
    }

    /**
     * The service account that sent the request, if any.
     */
    public function withServiceAccountID(?string $serviceAccountID): self
    {
        $self = clone $this;
        $self['serviceAccountID'] = $serviceAccountID;

        return $self;
    }

    /**
     * When the request was decided.
     */
    public function withTimestamp(\DateTimeInterface $timestamp): self
    {
        $self = clone $this;
        $self['timestamp'] = $timestamp;

        return $self;
    }

    /**
     * The user who sent the request. For a request with a service account token, or one sent into a managed organization, this is an organization's ID.
     */
    public function withUserID(string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

        return $self;
    }
}
