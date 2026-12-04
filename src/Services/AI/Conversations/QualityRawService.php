<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Conversations;

use Telnyx\AI\Conversations\Quality\ConversationQuality;
use Telnyx\AI\Conversations\Quality\QualityGetResponse;
use Telnyx\AI\Conversations\Quality\QualityListParams;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Conversations\QualityRawContract;

/**
 * Manage historical AI assistant conversations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class QualityRawService implements QualityRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * List per-call quality records of AI Assistant voice calls, newest call first, filtered by assistant, assistant version and the time the call ended. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
     *
     * @param array{
     *   assistantID?: string,
     *   assistantVersionID?: string,
     *   endedAtGte?: \DateTimeInterface,
     *   endedAtLte?: \DateTimeInterface,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|QualityListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<ConversationQuality>>
     *
     * @throws APIException
     */
    public function list(
        array|QualityListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = QualityListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ai/conversations/quality',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'assistantID' => 'assistant_id',
                    'assistantVersionID' => 'assistant_version_id',
                    'endedAtGte' => 'ended_at[gte]',
                    'endedAtLte' => 'ended_at[lte]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: ConversationQuality::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Retrieve the per-call quality record of an AI Assistant voice call. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ai/conversations/%1$s/quality', $conversationID],
            options: $requestOptions,
            convert: QualityGetResponse::class,
        );
    }
}
