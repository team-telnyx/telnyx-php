<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Conversations;

use Telnyx\AI\Conversations\Quality\ConversationQuality;
use Telnyx\AI\Conversations\Quality\QualityGetResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Conversations\QualityContract;

/**
 * Manage historical AI assistant conversations.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class QualityService implements QualityContract
{
    /**
     * @api
     */
    public QualityRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new QualityRawService($client);
    }

    /**
     * @api
     *
     * List per-call quality records of AI Assistant voice calls, newest call first, filtered by assistant, assistant version and the time the call ended. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
     *
     * @param string $assistantID only calls handled by this assistant
     * @param string $assistantVersionID only calls that ran this assistant version
     * @param \DateTimeInterface $endedAtGte only calls that ended at or after this time (ISO 8601)
     * @param \DateTimeInterface $endedAtLte only calls that ended at or before this time (ISO 8601)
     * @param int $pageNumber page number (1-based)
     * @param int $pageSize records per page
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<ConversationQuality>
     *
     * @throws APIException
     */
    public function list(
        ?string $assistantID = null,
        ?string $assistantVersionID = null,
        ?\DateTimeInterface $endedAtGte = null,
        ?\DateTimeInterface $endedAtLte = null,
        int $pageNumber = 1,
        int $pageSize = 20,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'assistantID' => $assistantID ?? Omitted::VALUE,
                'assistantVersionID' => $assistantVersionID ?? Omitted::VALUE,
                'endedAtGte' => $endedAtGte ?? Omitted::VALUE,
                'endedAtLte' => $endedAtLte ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieve the per-call quality record of an AI Assistant voice call. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
     *
     * @param string $conversationID ID of the conversation
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function get(
        string $conversationID,
        RequestOptions|array|null $requestOptions = null
    ): QualityGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->get($conversationID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
