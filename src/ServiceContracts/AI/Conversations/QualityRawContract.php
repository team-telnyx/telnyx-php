<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Conversations;

use Telnyx\AI\Conversations\Quality\ConversationQuality;
use Telnyx\AI\Conversations\Quality\QualityGetResponse;
use Telnyx\AI\Conversations\Quality\QualityListParams;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface QualityRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|QualityListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<ConversationQuality>>
     *
     * @throws APIException
     */
    public function list(
        array|QualityListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $conversationID ID of the conversation
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<QualityGetResponse>
     *
     * @throws APIException
     */
    public function get(
        string $conversationID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
