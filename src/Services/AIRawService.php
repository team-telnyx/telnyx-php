<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\AI\AIGetConversationHistoriesResponse;
use Telnyx\AI\AIGetSandboxAccessResponse;
use Telnyx\AI\AIGetSandboxGPUTypesResponse;
use Telnyx\AI\AIRetrieveConversationHistoriesParams;
use Telnyx\AI\AIRetrieveConversationHistoriesParams\Region;
use Telnyx\AI\AIRetrieveSandboxGPUTypesParams;
use Telnyx\AI\AISummarizeParams;
use Telnyx\AI\AISummarizeResponse;
use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AIRawContract;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class AIRawService implements AIRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Performs semantic vector search across conversation history records.
     *
     * **How it works:**
     * 1. The query text is embedded into a 1024-dimensional vector using the multilingual-e5-large model.
     * 2. The vector is compared against indexed record chunks using semantic similarity search.
     * 3. When no region is specified, all regions are queried in parallel (fan-out) and results are merged by score.
     * 4. Results are ranked by similarity score (descending) and paginated via `page[number]` / `page[size]`.
     *
     * **Authentication:** Requires a Telnyx API key via `Authorization: Bearer <key>`. Results are automatically scoped to the caller's organization — `organization_id` is injected from the auth token and cannot be overridden.
     *
     * **Chunking:** Records are split into chunks of up to 480 tokens with 64-token overlap at ingestion time. Each search result represents a single chunk, with `chunk_index` and `chunk_total` indicating its position within the original record.
     *
     * **Filtering:** Use `filter[field][operator]=value` query parameters to narrow results before vector search.
     *
     * Top-level filterable fields: `user_id`, `region`, `record_id`, `record_created_at`, `ingested_at`, `retention`
     *
     * Note: `retention` is filter-only — it can be used to narrow results but is not returned in the response body.
     *
     * Metadata fields: any field not in the list above is resolved to `data.metadata.<field>` (e.g., `filter[language]=en` → `data.metadata.language`).
     *
     * Supported filter operators:
     * - `eq` — exact match (default when no operator specified)
     * - `in` — match any of comma-separated values
     * - `gte`, `gt`, `lte`, `lt` — range comparisons (useful for date filtering)
     * - `contains` — wildcard substring match
     *
     * **Examples:**
     * - `GET /v2/ai/conversation_histories?q=billing+issue&page[size]=10`
     * - `GET /v2/ai/conversation_histories?q=setup+guide&region=USA&min_score=0.5`
     * - `GET /v2/ai/conversation_histories?q=refund&filter[record_created_at][gte]=2026-01-01T00:00:00Z`
     * - `GET /v2/ai/conversation_histories?q=outage&filter[region][in]=USA,DEU`
     * - `GET /v2/ai/conversation_histories?q=hold+time&filter[language]=en`
     *
     * @param array{
     *   q: string,
     *   filterIngestedAtGte?: \DateTimeInterface,
     *   filterIngestedAtLte?: \DateTimeInterface,
     *   filterRecordCreatedAtGte?: \DateTimeInterface,
     *   filterRecordCreatedAtLte?: \DateTimeInterface,
     *   filterRecordID?: string,
     *   filterRegionIn?: string,
     *   filterRetention?: string,
     *   filterUserID?: string,
     *   minScore?: float,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   region?: Region|value-of<Region>,
     * }|AIRetrieveConversationHistoriesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<AIGetConversationHistoriesResponse>>
     *
     * @throws APIException
     */
    public function retrieveConversationHistories(
        array|AIRetrieveConversationHistoriesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AIRetrieveConversationHistoriesParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ai/conversation_histories',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterIngestedAtGte' => 'filter[ingested_at][gte]',
                    'filterIngestedAtLte' => 'filter[ingested_at][lte]',
                    'filterRecordCreatedAtGte' => 'filter[record_created_at][gte]',
                    'filterRecordCreatedAtLte' => 'filter[record_created_at][lte]',
                    'filterRecordID' => 'filter[record_id]',
                    'filterRegionIn' => 'filter[region][in]',
                    'filterRetention' => 'filter[retention]',
                    'filterUserID' => 'filter[user_id]',
                    'minScore' => 'min_score',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: AIGetConversationHistoriesResponse::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Tells you whether Sandboxes is enabled for your organization. During the invite-only preview, only enabled organizations can use the other Sandboxes endpoints; for any other organization they answer `403 sandboxes_not_whitelisted`. This endpoint answers `200` either way.
     *
     * `whitelisted: true` doesn't override the other checks: account verification, quotas, and `sandboxes_disabled` or `sandbox_creation_paused` still apply.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AIGetSandboxAccessResponse>
     *
     * @throws APIException
     */
    public function retrieveSandboxAccess(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ai/sandbox-access',
            options: $requestOptions,
            convert: AIGetSandboxAccessResponse::class,
        );
    }

    /**
     * @api
     *
     * Lists the GPU types you can rent: each with the GPU counts it can be rented with, the CPU, memory and disk a sandbox of that type gets per GPU, and your organization's current price for it (`prices`). Types are priced per GPU per minute and billed per second while a sandbox runs.
     *
     * A sandbox's `gpu.count` must be one of the type's `allowed_counts`. The largest is the number of GPUs on a node of the type, so it rents the whole node; a smaller count, such as `1`, rents that many of the node's GPUs. Read the count from this list rather than hard-coding it. A sandbox's CPU, memory and disk are the type's per-GPU defaults × its GPU count. Requesting a type or count that isn't listed fails with `resources_not_allowed`.
     *
     * @param array{
     *   pageNumber?: int, pageSize?: int
     * }|AIRetrieveSandboxGPUTypesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AIGetSandboxGPUTypesResponse>
     *
     * @throws APIException
     */
    public function retrieveSandboxGPUTypes(
        array|AIRetrieveSandboxGPUTypesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AIRetrieveSandboxGPUTypesParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ai/sandbox-gpu-types',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: AIGetSandboxGPUTypesResponse::class,
        );
    }

    /**
     * @api
     *
     * Generate a summary of a file's contents.
     *
     *  Supports the following text formats:
     * - PDF, HTML, txt, json, csv
     *
     *  Supports the following media formats (billed for both the transcription and summary):
     * - flac, mp3, mp4, mpeg, mpga, m4a, ogg, wav, or webm
     * - Up to 100 MB
     *
     * @param array{
     *   bucket: string,
     *   filename: string,
     *   systemPrompt?: string,
     *   idempotencyKey?: string,
     * }|AISummarizeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AISummarizeResponse>
     *
     * @throws APIException
     */
    public function summarize(
        array|AISummarizeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AISummarizeParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'ai/summarize',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: AISummarizeResponse::class,
        );
    }
}
