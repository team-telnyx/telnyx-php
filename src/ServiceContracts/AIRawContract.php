<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\AI\AIGetConversationHistoriesResponse;
use Telnyx\AI\AIGetSandboxAccessResponse;
use Telnyx\AI\AIGetSandboxGPUTypesResponse;
use Telnyx\AI\AIRetrieveConversationHistoriesParams;
use Telnyx\AI\AIRetrieveSandboxGPUTypesParams;
use Telnyx\AI\AISummarizeParams;
use Telnyx\AI\AISummarizeResponse;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface AIRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AIRetrieveConversationHistoriesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<AIGetConversationHistoriesResponse>>
     *
     * @throws APIException
     */
    public function retrieveConversationHistories(
        array|AIRetrieveConversationHistoriesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AIGetSandboxAccessResponse>
     *
     * @throws APIException
     */
    public function retrieveSandboxAccess(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|AIRetrieveSandboxGPUTypesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AIGetSandboxGPUTypesResponse>
     *
     * @throws APIException
     */
    public function retrieveSandboxGPUTypes(
        array|AIRetrieveSandboxGPUTypesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|AISummarizeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AISummarizeResponse>
     *
     * @throws APIException
     */
    public function summarize(
        array|AISummarizeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
