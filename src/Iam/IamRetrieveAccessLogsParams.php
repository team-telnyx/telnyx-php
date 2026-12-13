<?php

declare(strict_types=1);

namespace Telnyx\Iam;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\IamRetrieveAccessLogsParams\FilterDecision;

/**
 * Lists the organization's requests that IAM allowed or denied, oldest first, with the action each needed, the decision, the reason, and the roles behind it. Requests IAM does not decide are not listed. The organization owner's requests appear only when IAM refuses them, and an organization that has not enabled IAM has entries only for the seven actions a signed-in user always keeps, apart from requests sent into it from a manager organization.
 *
 * A request sent into a managed organization with `X-Managed-Account-Id` is decided for its sender but listed in the managed organization's access logs, with the managed organization's ID as `user_id`. For such a request, the sender's organization lists only a refused `managed_account.impersonate`.
 *
 * The time range runs from `start_time` to `end_time` and spans at most 14 days. `end_time` defaults to now, and `start_time` to 14 days before `end_time`. Pages hold up to 500 entries, 249 by default. Pass `metadata.cursors.after` as `page[after]` to get the next page.
 *
 * Its action is `iam_access_logs.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\IamService::retrieveAccessLogs()
 *
 * @phpstan-type IamRetrieveAccessLogsParamsShape = array{
 *   endTime?: \DateTimeInterface|null,
 *   filterAction?: list<string>|null,
 *   filterCredID?: list<string>|null,
 *   filterDecisionReason?: list<string>|null,
 *   filterDecision?: null|FilterDecision|value-of<FilterDecision>,
 *   filterRequestID?: list<string>|null,
 *   filterRoleID?: list<string>|null,
 *   filterServiceAccountID?: list<string>|null,
 *   filterUserID?: list<string>|null,
 *   pageAfter?: string|null,
 *   pageSize?: int|null,
 *   startTime?: \DateTimeInterface|null,
 * }
 */
final class IamRetrieveAccessLogsParams implements BaseModel
{
    /** @use SdkModel<IamRetrieveAccessLogsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The end of the time range, in ISO 8601. Defaults to now.
     */
    #[Optional]
    public ?\DateTimeInterface $endTime;

    /**
     * Keeps the entries for these actions. One value, or several separated by commas.
     *
     * @var list<string>|null $filterAction
     */
    #[Optional(list: 'string')]
    public ?array $filterAction;

    /**
     * Keeps the requests made with these credentials, such as an API key ID. One value, or several separated by commas.
     *
     * @var list<string>|null $filterCredID
     */
    #[Optional(list: 'string')]
    public ?array $filterCredID;

    /**
     * Keeps the entries with these reasons. One value, or several separated by commas.
     *
     * @var list<string>|null $filterDecisionReason
     */
    #[Optional(list: 'string')]
    public ?array $filterDecisionReason;

    /**
     * Keeps the allowed or the refused requests.
     *
     * @var value-of<FilterDecision>|null $filterDecision
     */
    #[Optional(enum: FilterDecision::class)]
    public ?string $filterDecision;

    /**
     * Keeps the entries of these requests. One value, or several separated by commas.
     *
     * @var list<string>|null $filterRequestID
     */
    #[Optional(list: 'string')]
    public ?array $filterRequestID;

    /**
     * Keeps the entries where these roles allowed or denied the request. One value, or several separated by commas.
     *
     * @var list<string>|null $filterRoleID
     */
    #[Optional(list: 'string')]
    public ?array $filterRoleID;

    /**
     * Keeps the requests of these service accounts. One value, or several separated by commas.
     *
     * @var list<string>|null $filterServiceAccountID
     */
    #[Optional(list: 'string')]
    public ?array $filterServiceAccountID;

    /**
     * Keeps the requests of these users. One value, or several separated by commas.
     *
     * @var list<string>|null $filterUserID
     */
    #[Optional(list: 'string')]
    public ?array $filterUserID;

    /**
     * The cursor of the next page, from `metadata.cursors.after`.
     */
    #[Optional]
    public ?string $pageAfter;

    /**
     * The number of entries per page.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * The start of the time range, in ISO 8601. Defaults to 14 days before `end_time`.
     */
    #[Optional]
    public ?\DateTimeInterface $startTime;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $filterAction
     * @param list<string>|null $filterCredID
     * @param list<string>|null $filterDecisionReason
     * @param FilterDecision|value-of<FilterDecision>|null $filterDecision
     * @param list<string>|null $filterRequestID
     * @param list<string>|null $filterRoleID
     * @param list<string>|null $filterServiceAccountID
     * @param list<string>|null $filterUserID
     */
    public static function with(
        ?\DateTimeInterface $endTime = null,
        ?array $filterAction = null,
        ?array $filterCredID = null,
        ?array $filterDecisionReason = null,
        FilterDecision|string|null $filterDecision = null,
        ?array $filterRequestID = null,
        ?array $filterRoleID = null,
        ?array $filterServiceAccountID = null,
        ?array $filterUserID = null,
        ?string $pageAfter = null,
        ?int $pageSize = null,
        ?\DateTimeInterface $startTime = null,
    ): self {
        $self = new self;

        null !== $endTime && $self['endTime'] = $endTime;
        null !== $filterAction && $self['filterAction'] = $filterAction;
        null !== $filterCredID && $self['filterCredID'] = $filterCredID;
        null !== $filterDecisionReason && $self['filterDecisionReason'] = $filterDecisionReason;
        null !== $filterDecision && $self['filterDecision'] = $filterDecision;
        null !== $filterRequestID && $self['filterRequestID'] = $filterRequestID;
        null !== $filterRoleID && $self['filterRoleID'] = $filterRoleID;
        null !== $filterServiceAccountID && $self['filterServiceAccountID'] = $filterServiceAccountID;
        null !== $filterUserID && $self['filterUserID'] = $filterUserID;
        null !== $pageAfter && $self['pageAfter'] = $pageAfter;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $startTime && $self['startTime'] = $startTime;

        return $self;
    }

    /**
     * The end of the time range, in ISO 8601. Defaults to now.
     */
    public function withEndTime(\DateTimeInterface $endTime): self
    {
        $self = clone $this;
        $self['endTime'] = $endTime;

        return $self;
    }

    /**
     * Keeps the entries for these actions. One value, or several separated by commas.
     *
     * @param list<string> $filterAction
     */
    public function withFilterAction(array $filterAction): self
    {
        $self = clone $this;
        $self['filterAction'] = $filterAction;

        return $self;
    }

    /**
     * Keeps the requests made with these credentials, such as an API key ID. One value, or several separated by commas.
     *
     * @param list<string> $filterCredID
     */
    public function withFilterCredID(array $filterCredID): self
    {
        $self = clone $this;
        $self['filterCredID'] = $filterCredID;

        return $self;
    }

    /**
     * Keeps the entries with these reasons. One value, or several separated by commas.
     *
     * @param list<string> $filterDecisionReason
     */
    public function withFilterDecisionReason(array $filterDecisionReason): self
    {
        $self = clone $this;
        $self['filterDecisionReason'] = $filterDecisionReason;

        return $self;
    }

    /**
     * Keeps the allowed or the refused requests.
     *
     * @param FilterDecision|value-of<FilterDecision> $filterDecision
     */
    public function withFilterDecision(
        FilterDecision|string $filterDecision
    ): self {
        $self = clone $this;
        $self['filterDecision'] = $filterDecision;

        return $self;
    }

    /**
     * Keeps the entries of these requests. One value, or several separated by commas.
     *
     * @param list<string> $filterRequestID
     */
    public function withFilterRequestID(array $filterRequestID): self
    {
        $self = clone $this;
        $self['filterRequestID'] = $filterRequestID;

        return $self;
    }

    /**
     * Keeps the entries where these roles allowed or denied the request. One value, or several separated by commas.
     *
     * @param list<string> $filterRoleID
     */
    public function withFilterRoleID(array $filterRoleID): self
    {
        $self = clone $this;
        $self['filterRoleID'] = $filterRoleID;

        return $self;
    }

    /**
     * Keeps the requests of these service accounts. One value, or several separated by commas.
     *
     * @param list<string> $filterServiceAccountID
     */
    public function withFilterServiceAccountID(
        array $filterServiceAccountID
    ): self {
        $self = clone $this;
        $self['filterServiceAccountID'] = $filterServiceAccountID;

        return $self;
    }

    /**
     * Keeps the requests of these users. One value, or several separated by commas.
     *
     * @param list<string> $filterUserID
     */
    public function withFilterUserID(array $filterUserID): self
    {
        $self = clone $this;
        $self['filterUserID'] = $filterUserID;

        return $self;
    }

    /**
     * The cursor of the next page, from `metadata.cursors.after`.
     */
    public function withPageAfter(string $pageAfter): self
    {
        $self = clone $this;
        $self['pageAfter'] = $pageAfter;

        return $self;
    }

    /**
     * The number of entries per page.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * The start of the time range, in ISO 8601. Defaults to 14 days before `end_time`.
     */
    public function withStartTime(\DateTimeInterface $startTime): self
    {
        $self = clone $this;
        $self['startTime'] = $startTime;

        return $self;
    }
}
