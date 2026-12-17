<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\AI\AIGetConversationHistoriesResponse;
use Telnyx\AI\AIGetSandboxAccessResponse;
use Telnyx\AI\AIGetSandboxGPUTypesResponse;
use Telnyx\AI\AIRetrieveConversationHistoriesParams\Region;
use Telnyx\AI\AISummarizeResponse;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AIContract;
use Telnyx\Services\AI\AnthropicService;
use Telnyx\Services\AI\AssistantsService;
use Telnyx\Services\AI\AudioService;
use Telnyx\Services\AI\AvatarsService;
use Telnyx\Services\AI\ChatService;
use Telnyx\Services\AI\ClustersService;
use Telnyx\Services\AI\CollectionsService;
use Telnyx\Services\AI\ConversationsService;
use Telnyx\Services\AI\EmbeddingsService;
use Telnyx\Services\AI\IntegrationsService;
use Telnyx\Services\AI\KnowledgeService;
use Telnyx\Services\AI\McpServersService;
use Telnyx\Services\AI\MemoryService;
use Telnyx\Services\AI\MissionsService;
use Telnyx\Services\AI\OpenAIService;
use Telnyx\Services\AI\SandboxesService;
use Telnyx\Services\AI\TestsService;
use Telnyx\Services\AI\ToolsService;
use Telnyx\Services\AI\TypesafeService;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class AIService implements AIContract
{
    /**
     * @api
     */
    public AIRawService $raw;

    /**
     * @api
     */
    public AssistantsService $assistants;

    /**
     * @api
     */
    public AudioService $audio;

    /**
     * @api
     */
    public ChatService $chat;

    /**
     * @api
     */
    public ClustersService $clusters;

    /**
     * @api
     */
    public CollectionsService $collections;

    /**
     * @api
     */
    public ConversationsService $conversations;

    /**
     * @api
     */
    public EmbeddingsService $embeddings;

    /**
     * @api
     */
    public IntegrationsService $integrations;

    /**
     * @api
     */
    public McpServersService $mcpServers;

    /**
     * @api
     */
    public MissionsService $missions;

    /**
     * @api
     */
    public OpenAIService $openai;

    /**
     * @api
     */
    public ToolsService $tools;

    /**
     * @api
     */
    public AnthropicService $anthropic;

    /**
     * @api
     */
    public KnowledgeService $knowledge;

    /**
     * @api
     */
    public TypesafeService $typesafe;

    /**
     * @api
     */
    public MemoryService $memory;

    /**
     * @api
     */
    public AvatarsService $avatars;

    /**
     * @api
     */
    public TestsService $tests;

    /**
     * @api
     */
    public SandboxesService $sandboxes;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AIRawService($client);
        $this->assistants = new AssistantsService($client);
        $this->audio = new AudioService($client);
        $this->chat = new ChatService($client);
        $this->clusters = new ClustersService($client);
        $this->collections = new CollectionsService($client);
        $this->conversations = new ConversationsService($client);
        $this->embeddings = new EmbeddingsService($client);
        $this->integrations = new IntegrationsService($client);
        $this->mcpServers = new McpServersService($client);
        $this->missions = new MissionsService($client);
        $this->openai = new OpenAIService($client);
        $this->tools = new ToolsService($client);
        $this->anthropic = new AnthropicService($client);
        $this->knowledge = new KnowledgeService($client);
        $this->typesafe = new TypesafeService($client);
        $this->memory = new MemoryService($client);
        $this->avatars = new AvatarsService($client);
        $this->tests = new TestsService($client);
        $this->sandboxes = new SandboxesService($client);
    }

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
     * @param string $q Natural language search query. The text is embedded into a 1024-dimensional vector and compared against indexed record chunks using semantic similarity.
     * @param \DateTimeInterface $filterIngestedAtGte only include records ingested (chunked, embedded, and indexed) on or after this ISO 8601 timestamp
     * @param \DateTimeInterface $filterIngestedAtLte only include records ingested (chunked, embedded, and indexed) on or before this ISO 8601 timestamp
     * @param \DateTimeInterface $filterRecordCreatedAtGte only include records whose original creation time is on or after this ISO 8601 timestamp
     * @param \DateTimeInterface $filterRecordCreatedAtLte only include records whose original creation time is on or before this ISO 8601 timestamp
     * @param string $filterRecordID filter to chunks belonging to a specific parent record (exact match)
     * @param string $filterRegionIn Filter by the region stored on the record. Comma-separated to match multiple regions (USA, DEU, AUS, UAE). Distinct from the `region` parameter, which selects which cluster(s) are queried.
     * @param string $filterRetention Filter by retention policy (exact match). Filter-only: not returned in the response body.
     * @param string $filterUserID filter to records owned by a specific user (exact match)
     * @param float $minScore Minimum cosine similarity score threshold (0.0 to 1.0). Results below this threshold are excluded.
     * @param int $pageNumber Page number to return (1-based). Defaults to 1.
     * @param int $pageSize Number of results per page. Defaults to 20, maximum 100.
     * @param Region|value-of<Region> $region Restrict search to a specific region. When omitted, all regions are queried in parallel (fan-out) and results are merged by similarity score.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<AIGetConversationHistoriesResponse>
     *
     * @throws APIException
     */
    public function retrieveConversationHistories(
        string $q,
        ?\DateTimeInterface $filterIngestedAtGte = null,
        ?\DateTimeInterface $filterIngestedAtLte = null,
        ?\DateTimeInterface $filterRecordCreatedAtGte = null,
        ?\DateTimeInterface $filterRecordCreatedAtLte = null,
        ?string $filterRecordID = null,
        ?string $filterRegionIn = null,
        ?string $filterRetention = null,
        ?string $filterUserID = null,
        float $minScore = 0,
        int $pageNumber = 1,
        int $pageSize = 20,
        Region|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'q' => $q,
                'filterIngestedAtGte' => $filterIngestedAtGte ?? Omitted::VALUE,
                'filterIngestedAtLte' => $filterIngestedAtLte ?? Omitted::VALUE,
                'filterRecordCreatedAtGte' => $filterRecordCreatedAtGte ?? Omitted::VALUE,
                'filterRecordCreatedAtLte' => $filterRecordCreatedAtLte ?? Omitted::VALUE,
                'filterRecordID' => $filterRecordID ?? Omitted::VALUE,
                'filterRegionIn' => $filterRegionIn ?? Omitted::VALUE,
                'filterRetention' => $filterRetention ?? Omitted::VALUE,
                'filterUserID' => $filterUserID ?? Omitted::VALUE,
                'minScore' => $minScore,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveConversationHistories(params: $params, requestOptions: $requestOptions);

        return $response->parse();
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
     * @throws APIException
     */
    public function retrieveSandboxAccess(
        RequestOptions|array|null $requestOptions = null
    ): AIGetSandboxAccessResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveSandboxAccess(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the GPU types you can rent: each with the GPU counts it can be rented with, the CPU, memory and disk a sandbox of that type gets per GPU, and your organization's current price for it (`prices`). Types are priced per GPU per minute and billed per second while a sandbox runs.
     *
     * A sandbox's `gpu.count` must be one of the type's `allowed_counts`. The largest is the number of GPUs on a node of the type, so it rents the whole node; a smaller count, such as `1`, rents that many of the node's GPUs. Read the count from this list rather than hard-coding it. A sandbox's CPU, memory and disk are the type's per-GPU defaults × its GPU count. Requesting a type or count that isn't listed fails with `resources_not_allowed`.
     *
     * @param int $pageNumber page number (1-based)
     * @param int $pageSize number of items per page (max 100)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveSandboxGPUTypes(
        int $pageNumber = 1,
        int $pageSize = 20,
        RequestOptions|array|null $requestOptions = null,
    ): AIGetSandboxGPUTypesResponse {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveSandboxGPUTypes(params: $params, requestOptions: $requestOptions);

        return $response->parse();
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
     * @param string $bucket body param: The name of the bucket that contains the file to be summarized
     * @param string $filename body param: The name of the file to be summarized
     * @param string $systemPrompt body param: A system prompt to guide the summary generation
     * @param string $idempotencyKey Header param: Optional opaque, unquoted key for safely retrying the same logical request. Keys must contain 1 to 255 letters, numbers, hyphens, or underscores. Generate a unique UUID v4 for each operation and reuse it only when retrying that operation with the same request. Invalid headers—including duplicate, empty, malformed, or overlong values—return 400 with error code 10015. A request already in progress with the same key returns 409; reusing the key with a different request returns 422. Only successful responses are replayed, for up to 24 hours. Do not include sensitive data in the key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function summarize(
        string $bucket,
        string $filename,
        ?string $systemPrompt = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): AISummarizeResponse {
        $params = array_filter(
            [
                'bucket' => $bucket,
                'filename' => $filename,
                'systemPrompt' => $systemPrompt ?? Omitted::VALUE,
                'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->summarize(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
