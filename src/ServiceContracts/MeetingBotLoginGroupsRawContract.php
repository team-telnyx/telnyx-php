<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupCreateParams;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupListResponse;
use Telnyx\MeetingBotLoginGroups\MeetingBotLoginGroupResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface MeetingBotLoginGroupsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|MeetingBotLoginGroupCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MeetingBotLoginGroupResponse>
     *
     * @throws APIException
     */
    public function create(
        array|MeetingBotLoginGroupCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MeetingBotLoginGroupListResponse>
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;
}
