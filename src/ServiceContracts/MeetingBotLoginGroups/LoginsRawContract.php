<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\MeetingBotLoginGroups;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\Logins\LoginCreateParams;
use Telnyx\MeetingBotLoginGroups\Logins\LoginDeleteParams;
use Telnyx\MeetingBotLoginGroups\Logins\LoginNewResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface LoginsRawContract
{
    /**
     * @api
     *
     * @param string $id login group ID
     * @param array<string,mixed>|LoginCreateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $loginID login ID
     * @param array<string,mixed>|LoginDeleteParams $params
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
    ): BaseResponse;
}
