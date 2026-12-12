<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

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

/**
 * @phpstan-import-type RequestShape from \Telnyx\Iam\IamSimulateParams\Request
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface IamContract
{
    /**
     * @api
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
    ): IamExplainResponse;

    /**
     * @api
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
    ): IamGetAccessLogsResponse;

    /**
     * @api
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
    ): IamSimulateResponse;
}
