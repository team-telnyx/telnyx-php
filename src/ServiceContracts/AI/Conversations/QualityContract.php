<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI\Conversations;

use Telnyx\AI\Conversations\Quality\ConversationQuality;
use Telnyx\AI\Conversations\Quality\QualityGetResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface QualityContract
{
    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $conversationID ID of the conversation
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function get(
        string $conversationID,
        RequestOptions|array|null $requestOptions = null
    ): QualityGetResponse;
}
