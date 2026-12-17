<?php

declare(strict_types=1);

namespace Telnyx\Services\MeetingBotLoginGroups;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\Logins\LoginCreateParams;
use Telnyx\MeetingBotLoginGroups\Logins\LoginDeleteParams;
use Telnyx\MeetingBotLoginGroups\Logins\LoginNewResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\MeetingBotLoginGroups\LoginsRawContract;

/**
 * Manage the customer-owned Google Meet and Teams accounts that signed-in bots join as.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class LoginsRawService implements LoginsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Add a bot account to a login group, or replace the secret of an address already in the group. Teams logins take `email` and `password`; Google Meet logins take `email`, `certificate`, and `private_key`. Secrets are stored encrypted and never returned. A group holds up to 100 logins.
     *
     * @param string $id login group ID
     * @param array{
     *   email: string,
     *   password: string,
     *   certificate: string,
     *   privateKey: string,
     *   workspaceDomain?: string,
     * }|LoginCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<LoginNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|LoginCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = LoginCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['meeting_bot_login_groups/%1$s/logins', $id],
            body: (object) $parsed,
            options: $options,
            convert: LoginNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Remove one bot account from a login group.
     *
     * @param string $loginID login ID
     * @param array{id: string}|LoginDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $loginID,
        array|LoginDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = LoginDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['meeting_bot_login_groups/%1$s/logins/%2$s', $id, $loginID],
            options: $options,
            convert: null,
        );
    }
}
