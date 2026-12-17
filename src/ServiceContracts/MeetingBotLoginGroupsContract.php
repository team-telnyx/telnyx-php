<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams\Platform;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupListResponse;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface MeetingBotLoginGroupsContract
{
    /**
     * @api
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
    ): MeetingBotLoginGroupResponse;

    /**
     * @api
     *
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingBotLoginGroupResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): MeetingBotLoginGroupListResponse;

    /**
     * @api
     *
     * @param string $id login group ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed;
}
