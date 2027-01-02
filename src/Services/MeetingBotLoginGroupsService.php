<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams\Platform;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupListResponse;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\MeetingBotLoginGroupsContract;
use Telnyx\Services\MeetingBotLoginGroups\LoginsService;

/**
 * Manage the customer-owned Google Meet and Teams accounts that signed-in bots join as.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class MeetingBotLoginGroupsService implements MeetingBotLoginGroupsContract
{
    /**
     * @api
     */
    public MeetingBotLoginGroupsRawService $raw;

    /**
     * @api
     */
    public LoginsService $logins;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new MeetingBotLoginGroupsRawService($client);
        $this->logins = new LoginsService($client);
    }

    /**
     * @api
     *
     * Create an empty group of bot accounts for one meeting platform. Add accounts with [Add a login](/api-reference/meeting-bot-login-groups/add-a-login), then reference the group in `sign_in.login_group_id` when creating a meeting session. An account can hold up to 50 login groups.
     *
     * @param string $name Letters, digits, spaces, and underscores, with at least one letter or digit. Unique per platform within the account.
     * @param Platform|value-of<Platform> $platform
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        Platform|string $platform,
        RequestOptions|array|null $requestOptions = null,
    ): MeetingBotLoginGroupResponse {
        $params = ['name' => $name, 'platform' => $platform];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieve a login group with the sign-in status of each login. A group owned by another account returns `404`.
     *
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingBotLoginGroupResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the authenticated account's login groups and their logins.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): MeetingBotLoginGroupListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a login group and all of its logins. New sessions can no longer reference the group.
     *
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
