<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\Iam\IamExplainParams;
use Telnyx\Iam\IamExplainParams\AuthMethod;
use Telnyx\Iam\IamExplainParams\PrincipalType;
use Telnyx\Iam\IamExplainResponse;
use Telnyx\Iam\IamGetAccessLogsResponse;
use Telnyx\Iam\IamRetrieveAccessLogsParams;
use Telnyx\Iam\IamRetrieveAccessLogsParams\FilterDecision;
use Telnyx\Iam\IamSimulateParams;
use Telnyx\Iam\IamSimulateParams\Request;
use Telnyx\Iam\IamSimulateResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\IamRawContract;

/**
 * @phpstan-import-type RequestShape from \Telnyx\Iam\IamSimulateParams\Request
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class IamRawService implements IamRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns what IAM decides for one action and one user or service account of the organization, from the principal's current grants, with the roles behind the decision. Nothing is changed.
     *
     * The action is an exact action ID, and a wildcard or an unknown action answers `422`. Explain decides for the principal, not for a credential, so it does not apply an API key's scope. While the organization has enabled IAM, explain applies the organization's guardrail, to the owner too. For a user other than the owner and one of the seven actions a signed-in user always keeps, it answers `allow` whether or not IAM is enabled. Explain does not check that the principal exists, so an unknown ID is decided like a principal without grants.
     *
     * Its action is `iam.explain`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
     *
     * @param array{
     *   action: string,
     *   authMethod: AuthMethod|value-of<AuthMethod>,
     *   principalID: string,
     *   principalType: PrincipalType|value-of<PrincipalType>,
     *   ip?: string|null,
     * }|IamExplainParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamExplainResponse>
     *
     * @throws APIException
     */
    public function explain(
        array|IamExplainParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = IamExplainParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'iam/explain',
            body: (object) $parsed,
            options: $options,
            convert: IamExplainResponse::class,
        );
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
     * @param array{
     *   endTime?: \DateTimeInterface,
     *   filterAction?: list<string>,
     *   filterCredID?: list<string>,
     *   filterDecisionReason?: list<string>,
     *   filterDecision?: FilterDecision|value-of<FilterDecision>,
     *   filterRequestID?: list<string>,
     *   filterRoleID?: list<string>,
     *   filterServiceAccountID?: list<string>,
     *   filterUserID?: list<string>,
     *   pageAfter?: string,
     *   pageSize?: int,
     *   startTime?: \DateTimeInterface,
     * }|IamRetrieveAccessLogsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamGetAccessLogsResponse>
     *
     * @throws APIException
     */
    public function retrieveAccessLogs(
        array|IamRetrieveAccessLogsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = IamRetrieveAccessLogsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'iam/access_logs',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'endTime' => 'end_time',
                    'filterAction' => 'filter[action]',
                    'filterCredID' => 'filter[cred_id]',
                    'filterDecisionReason' => 'filter[decision_reason]',
                    'filterDecision' => 'filter[decision]',
                    'filterRequestID' => 'filter[request_id]',
                    'filterRoleID' => 'filter[role_id]',
                    'filterServiceAccountID' => 'filter[service_account_id]',
                    'filterUserID' => 'filter[user_id]',
                    'pageAfter' => 'page[after]',
                    'pageSize' => 'page[size]',
                    'startTime' => 'start_time',
                ],
            ),
            options: $options,
            convert: IamGetAccessLogsResponse::class,
        );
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
     * @param array{
     *   principalID: string,
     *   principalType: IamSimulateParams\PrincipalType|value-of<IamSimulateParams\PrincipalType>,
     *   requests: list<Request|RequestShape>,
     *   withRoleIDs: list<string>,
     * }|IamSimulateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IamSimulateResponse>
     *
     * @throws APIException
     */
    public function simulate(
        array|IamSimulateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = IamSimulateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'iam/simulate',
            body: (object) $parsed,
            options: $options,
            convert: IamSimulateResponse::class,
        );
    }
}
