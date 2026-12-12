<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\Iam\IamExplainParams\AuthMethod;
use Telnyx\Iam\IamExplainParams\PrincipalType;
use Telnyx\Iam\IamExplainResponse;
use Telnyx\Iam\IamGetAccessLogsResponse;
use Telnyx\Iam\IamRetrieveAccessLogsParams\FilterDecision;
use Telnyx\Iam\IamSimulateParams\Request;
use Telnyx\Iam\IamSimulateResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\IamContract;
use Telnyx\Services\Iam\ActionsService;
use Telnyx\Services\Iam\APIKeysService;
use Telnyx\Services\Iam\GrantsService;
use Telnyx\Services\Iam\GuardrailService;
use Telnyx\Services\Iam\RolesService;
use Telnyx\Services\Iam\ServiceAccountsService;
use Telnyx\Services\Iam\SettingsService;

/**
 * @phpstan-import-type RequestShape from \Telnyx\Iam\IamSimulateParams\Request
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class IamService implements IamContract
{
    /**
     * @api
     */
    public IamRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @api
     */
    public APIKeysService $apiKeys;

    /**
     * @api
     */
    public GrantsService $grants;

    /**
     * @api
     */
    public RolesService $roles;

    /**
     * @api
     */
    public ServiceAccountsService $serviceAccounts;

    /**
     * @api
     */
    public SettingsService $settings;

    /**
     * @api
     */
    public GuardrailService $guardrail;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new IamRawService($client);
        $this->actions = new ActionsService($client);
        $this->apiKeys = new APIKeysService($client);
        $this->grants = new GrantsService($client);
        $this->roles = new RolesService($client);
        $this->serviceAccounts = new ServiceAccountsService($client);
        $this->settings = new SettingsService($client);
        $this->guardrail = new GuardrailService($client);
    }

    /**
     * @api
     *
     * Returns what IAM decides for one action and one user or service account of the organization, from the principal's current grants, with the roles behind the decision. Nothing is changed.
     *
     * The action is an exact action ID, and a wildcard or an unknown action answers `422`. Explain decides for the principal, not for a credential, so it does not apply an API key's scope. While the organization has enabled IAM, explain applies the organization's guardrail, to the owner too. For a user other than the owner and one of the seven actions a signed-in user always keeps, it answers `allow` whether or not IAM is enabled. Explain does not check that the principal exists, so an unknown ID is decided like a principal without grants.
     *
     * Its action is `iam.explain`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $action An exact action ID from the catalog. A wildcard is refused.
     * @param AuthMethod|value-of<AuthMethod> $authMethod Authentication method of the hypothetical request. Actual API-key scopes are not evaluated.
     * @param string $principalID the ID of the user or service account to decide for
     * @param PrincipalType|value-of<PrincipalType> $principalType whether the principal is a user or a service account
     * @param string|Omitted|null $ip The client IPv4 or IPv6 address to decide for, without a CIDR prefix. Without it, a matching statement with an IP condition counts as a deny.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function explain(
        string $action,
        AuthMethod|string $authMethod,
        string $principalID,
        PrincipalType|string $principalType,
        string|Omitted|null $ip = Omitted::VALUE,
        RequestOptions|array|null $requestOptions = null,
    ): IamExplainResponse {
        $params = array_filter(
            [
                'action' => $action,
                'authMethod' => $authMethod,
                'principalID' => $principalID,
                'principalType' => $principalType,
                'ip' => $ip,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->explain(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the organization's requests that IAM allowed or denied, oldest first, with the action each needed, the decision, the reason, and the roles behind it. Requests IAM does not decide are not listed. The organization owner's requests appear only when IAM refuses them, and an organization that has not enabled IAM has entries only for the seven actions a signed-in user always keeps, apart from requests sent into it from a manager organization.
     *
     * A request sent into a managed organization with `X-Managed-Account-Id` is decided for its sender but listed in the managed organization's access logs, with the managed organization's ID as `user_id`. For such a request, the sender's organization lists only a refused `managed_account.impersonate`.
     *
     * The time range runs from `start_time` to `end_time` and spans at most 14 days. `end_time` defaults to now, and `start_time` to 14 days before `end_time`. Pages hold up to 500 entries, 249 by default. Pass `metadata.cursors.after` as `page[after]` to get the next page.
     *
     * Its action is `iam_access_logs.read`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param \DateTimeInterface $endTime The end of the time range, in ISO 8601. Defaults to now.
     * @param list<string> $filterAction Keeps the entries for these actions. One value, or several separated by commas.
     * @param list<string> $filterCredID Keeps the requests made with these credentials, such as an API key ID. One value, or several separated by commas.
     * @param list<string> $filterDecisionReason Keeps the entries with these reasons. One value, or several separated by commas.
     * @param FilterDecision|value-of<FilterDecision> $filterDecision keeps the allowed or the refused requests
     * @param list<string> $filterRequestID Keeps the entries of these requests. One value, or several separated by commas.
     * @param list<string> $filterRoleID Keeps the entries where these roles allowed or denied the request. One value, or several separated by commas.
     * @param list<string> $filterServiceAccountID Keeps the requests of these service accounts. One value, or several separated by commas.
     * @param list<string> $filterUserID Keeps the requests of these users. One value, or several separated by commas.
     * @param string $pageAfter The cursor of the next page, from `metadata.cursors.after`.
     * @param int $pageSize the number of entries per page
     * @param \DateTimeInterface $startTime The start of the time range, in ISO 8601. Defaults to 14 days before `end_time`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveAccessLogs(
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
        int $pageSize = 249,
        ?\DateTimeInterface $startTime = null,
        RequestOptions|array|null $requestOptions = null,
    ): IamGetAccessLogsResponse {
        $params = array_filter(
            [
                'endTime' => $endTime ?? Omitted::VALUE,
                'filterAction' => $filterAction ?? Omitted::VALUE,
                'filterCredID' => $filterCredID ?? Omitted::VALUE,
                'filterDecisionReason' => $filterDecisionReason ?? Omitted::VALUE,
                'filterDecision' => $filterDecision ?? Omitted::VALUE,
                'filterRequestID' => $filterRequestID ?? Omitted::VALUE,
                'filterRoleID' => $filterRoleID ?? Omitted::VALUE,
                'filterServiceAccountID' => $filterServiceAccountID ?? Omitted::VALUE,
                'filterUserID' => $filterUserID ?? Omitted::VALUE,
                'pageAfter' => $pageAfter ?? Omitted::VALUE,
                'pageSize' => $pageSize,
                'startTime' => $startTime ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveAccessLogs(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Decides a list of requests for a user or a service account as if it held exactly the given roles instead of its current grants, whether or not the organization has enabled IAM. Nothing is changed, so this is how a role is tested before it is granted. One decision comes back per request, in the same order.
     *
     * A simulate names 1 to 10 roles of the organization and 1 to 50 requests, each an exact action ID. A role of another organization, a wildcard, or an unknown action answers `422`. Simulate decides from the given roles only, so it applies neither an API key's scope nor the actions a signed-in user always keeps. It applies the organization's guardrail whether or not IAM is enabled, to the owner too. The organization owner holds no roles, so the given roles do not change the owner's decisions.
     *
     * Its action is `iam.simulate`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param string $principalID the ID of the user or service account to decide for
     * @param \Telnyx\Iam\IamSimulateParams\PrincipalType|value-of<\Telnyx\Iam\IamSimulateParams\PrincipalType> $principalType whether the principal is a user or a service account
     * @param list<Request|RequestShape> $requests the requests to decide
     * @param list<string> $withRoleIDs The roles of the organization to decide with, in place of the principal's grants. Duplicates are removed.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function simulate(
        string $principalID,
        \Telnyx\Iam\IamSimulateParams\PrincipalType|string $principalType,
        array $requests,
        array $withRoleIDs,
        RequestOptions|array|null $requestOptions = null,
    ): IamSimulateResponse {
        $params = [
            'principalID' => $principalID,
            'principalType' => $principalType,
            'requests' => $requests,
            'withRoleIDs' => $withRoleIDs,
        ];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->simulate(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
