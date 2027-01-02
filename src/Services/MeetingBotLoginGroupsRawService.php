<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams\Platform;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupListResponse;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\MeetingBotLoginGroupsRawContract;

/**
 * Manage the customer-owned Google Meet and Teams accounts that signed-in bots join as.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class MeetingBotLoginGroupsRawService implements MeetingBotLoginGroupsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create an empty group of bot accounts for one meeting platform. Add accounts with [Add a login](/api-reference/meeting-bot-login-groups/add-a-login), then reference the group in `sign_in.login_group_id` when creating a meeting session. An account can hold up to 50 login groups.
     *
     * @param array{
     *   name: string, platform: Platform|value-of<Platform>
     * }|MeetingBotLoginGroupCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MeetingBotLoginGroupResponse>
     *
     * @throws APIException
     */
    public function create(
        array|MeetingBotLoginGroupCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MeetingBotLoginGroupCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'meeting_bot_login_groups',
            body: (object) $parsed,
            options: $options,
            convert: MeetingBotLoginGroupResponse::class,
        );
    }

    /**
     * @api
     *
     * Retrieve a login group with the sign-in status of each login. A group owned by another account returns `404`.
     *
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MeetingBotLoginGroupResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['meeting_bot_login_groups/%1$s', $id],
            options: $requestOptions,
            convert: MeetingBotLoginGroupResponse::class,
        );
    }

    /**
     * @api
     *
     * List the authenticated account's login groups and their logins.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MeetingBotLoginGroupListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'meeting_bot_login_groups',
            options: $requestOptions,
            convert: MeetingBotLoginGroupListResponse::class,
        );
    }

    /**
     * @api
     *
     * Delete a login group and all of its logins. New sessions can no longer reference the group.
     *
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['meeting_bot_login_groups/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }
}
