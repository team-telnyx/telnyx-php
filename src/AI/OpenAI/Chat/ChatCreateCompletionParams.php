<?php

declare(strict_types=1);

namespace Telnyx\AI\OpenAI\Chat;

use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Message;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Mode;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ReasoningEffort;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Region;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ResponseFormat\ResponseFormatJsonObject;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ResponseFormat\ResponseFormatJsonSchemaParam;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ResponseFormat\ResponseFormatText;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Stop;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Tool;
use Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ToolChoice;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Chat with a language model. This endpoint is consistent with the [OpenAI Chat Completions API](https://platform.openai.com/docs/api-reference/chat) and may be used with the OpenAI JS or Python SDK by setting the base URL to `https://api.telnyx.com/v2/ai/openai`.
 *
 * @see Telnyx\Services\AI\OpenAI\ChatService::createCompletion()
 *
 * @phpstan-import-type ResponseFormatVariants from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ResponseFormat
 * @phpstan-import-type StopVariants from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Stop
 * @phpstan-import-type ToolVariants from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Tool
 * @phpstan-import-type MessageShape from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Message
 * @phpstan-import-type ResponseFormatShape from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\ResponseFormat
 * @phpstan-import-type StopShape from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Stop
 * @phpstan-import-type ToolShape from \Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams\Tool
 *
 * @phpstan-type ChatCreateCompletionParamsShape = array{
 *   messages: list<Message|MessageShape>,
 *   apiKeyRef?: string|null,
 *   bestOf?: int|null,
 *   earlyStopping?: bool|null,
 *   enableThinking?: bool|null,
 *   frequencyPenalty?: float|null,
 *   lengthPenalty?: float|null,
 *   logprobs?: bool|null,
 *   maxTokens?: int|null,
 *   minP?: float|null,
 *   mode?: null|Mode|value-of<Mode>,
 *   model?: string|null,
 *   n?: float|null,
 *   presencePenalty?: float|null,
 *   reasoningEffort?: null|ReasoningEffort|value-of<ReasoningEffort>,
 *   region?: null|Region|value-of<Region>,
 *   responseFormat?: ResponseFormatShape|null,
 *   seed?: int|null,
 *   serviceTier?: string|null,
 *   stop?: StopShape|null,
 *   stream?: bool|null,
 *   temperature?: float|null,
 *   toolChoice?: null|ToolChoice|value-of<ToolChoice>,
 *   tools?: list<ToolShape>|null,
 *   topLogprobs?: int|null,
 *   topP?: float|null,
 *   useBeamSearch?: bool|null,
 * }
 */
final class ChatCreateCompletionParams implements BaseModel
{
    /** @use SdkModel<ChatCreateCompletionParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * A list of the previous chat messages for context.
     *
     * @var list<Message> $messages
     */
    #[Required(list: Message::class)]
    public array $messages;

    /**
     * If you are using an external inference provider like xAI or OpenAI, this field allows you to pass along a reference to your API key. After creating an [integration secret](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) for you API key, pass the secret's `identifier` in this field.
     */
    #[Optional('api_key_ref')]
    public ?string $apiKeyRef;

    /**
     * This is used with `use_beam_search` to determine how many candidate beams to explore.
     */
    #[Optional('best_of')]
    public ?int $bestOf;

    /**
     * This is used with `use_beam_search`. If `true`, generation stops as soon as there are `best_of` complete candidates; if `false`, a heuristic is applied and the generation stops when is it very unlikely to find better candidates.
     */
    #[Optional('early_stopping')]
    public ?bool $earlyStopping;

    /**
     * Whether to enable the thinking/reasoning phase for models that support it (e.g., QwQ, Qwen3). When set to false, the model will skip the internal reasoning step and respond directly, which can reduce latency. Defaults to true.
     */
    #[Optional('enable_thinking')]
    public ?bool $enableThinking;

    /**
     * Higher values will penalize the model from repeating the same output tokens.
     */
    #[Optional('frequency_penalty')]
    public ?float $frequencyPenalty;

    /**
     * This is used with `use_beam_search` to prefer shorter or longer completions.
     */
    #[Optional('length_penalty')]
    public ?float $lengthPenalty;

    /**
     * Whether to return log probabilities of the output tokens or not. If true, returns the log probabilities of each output token returned in the `content` of `message`.
     */
    #[Optional]
    public ?bool $logprobs;

    /**
     * Maximum number of completion (output) tokens, including reasoning and answer tokens combined. An omitted or null limit defaults to 8192 unless the model is excluded from that default; excluded models leave the limit to the serving engine. Explicit values and applied defaults are clamped to the model's max_completion_tokens metadata when that ceiling is set (see GET /v2/ai/openai/models). An omitted limit on an excluded model remains unset even when metadata declares a ceiling. Input and output together must fit the model's context window. Set an explicit limit when a bounded generation budget is required. For example, omitted or null limits default to 8192 for `zai-org/GLM-5.3` and `zai-org/GLM-5.3-Flash`. Hosted exclusions include `moonshotai/Kimi-K3`, `moonshotai/Kimi-K2.6`, `moonshotai/Kimi-K2.5`, `zai-org/GLM-5.2`, `zai-org/GLM-5.1-FP8`, `MiniMaxAI/MiniMax-M3-MXFP8`, `MiniMaxAI/MiniMax-M2.7`, `Qwen/Qwen3.8-27B`, `Qwen/Qwen3-235B-A22B`, `meta-llama/Llama-3.3-70B-Instruct`, `meta-llama/Meta-Llama-3.1-70B-Instruct`, `meta-llama/Meta-Llama-3.1-8B-Instruct` and `google/gemma-2b-it`. Legacy external and fine-tuned model IDs can also bypass the default; model discovery reports completion ceilings, not whether this default applies. Set an explicit limit for predictable behavior across models.
     */
    #[Optional('max_tokens', nullable: true)]
    public ?int $maxTokens;

    /**
     * This is an alternative to `top_p` that [many prefer](https://github.com/huggingface/transformers/issues/27670). Must be in [0, 1].
     */
    #[Optional('min_p')]
    public ?float $minP;

    /**
     * How strictly `region` is applied. `preferred` (the default when `region` is set) tries that region first and falls back to another when the model cannot be served there, so a request that would have succeeded still succeeds. `strict` pins the request: it is served from that region or it fails with a 422, never redirected to another region. Requires `region`.
     *
     * @var value-of<Mode>|null $mode
     */
    #[Optional(enum: Mode::class)]
    public ?string $mode;

    /**
     * The language model to chat with.
     */
    #[Optional]
    public ?string $model;

    /**
     * This will return multiple choices for you instead of a single chat completion.
     */
    #[Optional]
    public ?float $n;

    /**
     * Higher values will penalize the model from repeating the same output tokens.
     */
    #[Optional('presence_penalty')]
    public ?float $presencePenalty;

    /**
     * Controls the reasoning effort for models that support it. When set, the model spends more or less compute on internal reasoning before generating its response. Supported values: none, minimal, low, medium, high, xhigh, max. Not all models support all values; each model's accepted set is returned as `supported_reasoning_efforts` in the model list. An unsupported value is rejected with a 400 error naming the value and the supported set. When omitted, reasoning models use their default effort level. On the Responses API the same control is `reasoning.effort`.
     *
     * @var value-of<ReasoningEffort>|null $reasoningEffort
     */
    #[Optional('reasoning_effort', enum: ReasoningEffort::class)]
    public ?string $reasoningEffort;

    /**
     * Optional data-residency region the request should be served from, using the same vocabulary as your account's Data Locality setting. Behavior depends on `mode`. Supported for Telnyx-hosted models only: a request routed to an external provider never passes through Telnyx model routing, so a region cannot be enforced for it. Omit for today's latency-based routing.
     *
     * @var value-of<Region>|null $region
     */
    #[Optional(enum: Region::class)]
    public ?string $region;

    /**
     * Controls the format of the model output. `json_object` guarantees valid JSON output without defining a schema; `json_schema` constrains the output to the JSON schema you supply via the `json_schema` property and is the supported way to get guaranteed structured output on Telnyx-hosted models.
     *
     * @var ResponseFormatVariants|null $responseFormat
     */
    #[Optional('response_format')]
    public ResponseFormatText|ResponseFormatJsonObject|ResponseFormatJsonSchemaParam|null $responseFormat;

    /**
     * If specified, the system will make a best effort to sample deterministically, such that repeated requests with the same `seed` and parameters should return the same result.
     */
    #[Optional]
    public ?int $seed;

    /**
     * The service tier to use for this request. Supported values vary by model; use `GET /v2/ai/openai/models` and inspect the model's `service_tiers` field. If omitted, Telnyx-hosted models use `default`.
     */
    #[Optional('service_tier')]
    public ?string $serviceTier;

    /**
     * Up to 4 sequences where the API will stop generating further tokens. The returned text will not contain the stop sequence.
     *
     * @var StopVariants|null $stop
     */
    #[Optional(union: Stop::class)]
    public string|array|null $stop;

    /**
     * Whether or not to stream data-only server-sent events as they become available.
     */
    #[Optional]
    public ?bool $stream;

    /**
     * Adjusts the "creativity" of the model. Lower values make the model more deterministic and repetitive, while higher values make the model more random and creative.
     */
    #[Optional]
    public ?float $temperature;

    /** @var value-of<ToolChoice>|null $toolChoice */
    #[Optional('tool_choice', enum: ToolChoice::class)]
    public ?string $toolChoice;

    /**
     * The `function` tool type follows the same schema as the [OpenAI Chat Completions API](https://platform.openai.com/docs/api-reference/chat). The `retrieval` tool type is unique to Telnyx. You may pass a list of [embedded storage buckets](https://developers.telnyx.com/api-reference/embeddings/embed-documents) for retrieval-augmented generation.
     *
     * @var list<ToolVariants>|null $tools
     */
    #[Optional(list: Tool::class)]
    public ?array $tools;

    /**
     * This is used with `logprobs`. An integer between 0 and 20 specifying the number of most likely tokens to return at each token position, each with an associated log probability.
     */
    #[Optional('top_logprobs')]
    public ?int $topLogprobs;

    /**
     * An alternative or complement to `temperature`. This adjusts how many of the top possibilities to consider.
     */
    #[Optional('top_p')]
    public ?float $topP;

    /**
     * Setting this to `true` will allow the model to [explore more completion options](https://huggingface.co/blog/how-to-generate#beam-search). This is not supported by OpenAI.
     */
    #[Optional('use_beam_search')]
    public ?bool $useBeamSearch;

    /**
     * `new ChatCreateCompletionParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ChatCreateCompletionParams::with(messages: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ChatCreateCompletionParams)->withMessages(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<Message|MessageShape> $messages
     * @param Mode|value-of<Mode>|null $mode
     * @param ReasoningEffort|value-of<ReasoningEffort>|null $reasoningEffort
     * @param Region|value-of<Region>|null $region
     * @param ResponseFormatShape|null $responseFormat
     * @param StopShape|null $stop
     * @param ToolChoice|value-of<ToolChoice>|null $toolChoice
     * @param list<ToolShape>|null $tools
     */
    public static function with(
        array $messages,
        int|Omitted|null $maxTokens = Omitted::VALUE,
        ?string $apiKeyRef = null,
        ?int $bestOf = null,
        ?bool $earlyStopping = null,
        ?bool $enableThinking = null,
        ?float $frequencyPenalty = null,
        ?float $lengthPenalty = null,
        ?bool $logprobs = null,
        ?float $minP = null,
        Mode|string|null $mode = null,
        ?string $model = null,
        ?float $n = null,
        ?float $presencePenalty = null,
        ReasoningEffort|string|null $reasoningEffort = null,
        Region|string|null $region = null,
        ResponseFormatText|array|ResponseFormatJsonObject|ResponseFormatJsonSchemaParam|null $responseFormat = null,
        ?int $seed = null,
        ?string $serviceTier = null,
        string|array|null $stop = null,
        ?bool $stream = null,
        ?float $temperature = null,
        ToolChoice|string|null $toolChoice = null,
        ?array $tools = null,
        ?int $topLogprobs = null,
        ?float $topP = null,
        ?bool $useBeamSearch = null,
    ): self {
        $self = new self;

        $self['messages'] = $messages;

        null !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;
        null !== $bestOf && $self['bestOf'] = $bestOf;
        null !== $earlyStopping && $self['earlyStopping'] = $earlyStopping;
        null !== $enableThinking && $self['enableThinking'] = $enableThinking;
        null !== $frequencyPenalty && $self['frequencyPenalty'] = $frequencyPenalty;
        null !== $lengthPenalty && $self['lengthPenalty'] = $lengthPenalty;
        null !== $logprobs && $self['logprobs'] = $logprobs;
        Omitted::VALUE !== $maxTokens && $self['maxTokens'] = $maxTokens;
        null !== $minP && $self['minP'] = $minP;
        null !== $mode && $self['mode'] = $mode;
        null !== $model && $self['model'] = $model;
        null !== $n && $self['n'] = $n;
        null !== $presencePenalty && $self['presencePenalty'] = $presencePenalty;
        null !== $reasoningEffort && $self['reasoningEffort'] = $reasoningEffort;
        null !== $region && $self['region'] = $region;
        null !== $responseFormat && $self['responseFormat'] = $responseFormat;
        null !== $seed && $self['seed'] = $seed;
        null !== $serviceTier && $self['serviceTier'] = $serviceTier;
        null !== $stop && $self['stop'] = $stop;
        null !== $stream && $self['stream'] = $stream;
        null !== $temperature && $self['temperature'] = $temperature;
        null !== $toolChoice && $self['toolChoice'] = $toolChoice;
        null !== $tools && $self['tools'] = $tools;
        null !== $topLogprobs && $self['topLogprobs'] = $topLogprobs;
        null !== $topP && $self['topP'] = $topP;
        null !== $useBeamSearch && $self['useBeamSearch'] = $useBeamSearch;

        return $self;
    }

    /**
     * A list of the previous chat messages for context.
     *
     * @param list<Message|MessageShape> $messages
     */
    public function withMessages(array $messages): self
    {
        $self = clone $this;
        $self['messages'] = $messages;

        return $self;
    }

    /**
     * If you are using an external inference provider like xAI or OpenAI, this field allows you to pass along a reference to your API key. After creating an [integration secret](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) for you API key, pass the secret's `identifier` in this field.
     */
    public function withAPIKeyRef(string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * This is used with `use_beam_search` to determine how many candidate beams to explore.
     */
    public function withBestOf(int $bestOf): self
    {
        $self = clone $this;
        $self['bestOf'] = $bestOf;

        return $self;
    }

    /**
     * This is used with `use_beam_search`. If `true`, generation stops as soon as there are `best_of` complete candidates; if `false`, a heuristic is applied and the generation stops when is it very unlikely to find better candidates.
     */
    public function withEarlyStopping(bool $earlyStopping): self
    {
        $self = clone $this;
        $self['earlyStopping'] = $earlyStopping;

        return $self;
    }

    /**
     * Whether to enable the thinking/reasoning phase for models that support it (e.g., QwQ, Qwen3). When set to false, the model will skip the internal reasoning step and respond directly, which can reduce latency. Defaults to true.
     */
    public function withEnableThinking(bool $enableThinking): self
    {
        $self = clone $this;
        $self['enableThinking'] = $enableThinking;

        return $self;
    }

    /**
     * Higher values will penalize the model from repeating the same output tokens.
     */
    public function withFrequencyPenalty(float $frequencyPenalty): self
    {
        $self = clone $this;
        $self['frequencyPenalty'] = $frequencyPenalty;

        return $self;
    }

    /**
     * This is used with `use_beam_search` to prefer shorter or longer completions.
     */
    public function withLengthPenalty(float $lengthPenalty): self
    {
        $self = clone $this;
        $self['lengthPenalty'] = $lengthPenalty;

        return $self;
    }

    /**
     * Whether to return log probabilities of the output tokens or not. If true, returns the log probabilities of each output token returned in the `content` of `message`.
     */
    public function withLogprobs(bool $logprobs): self
    {
        $self = clone $this;
        $self['logprobs'] = $logprobs;

        return $self;
    }

    /**
     * Maximum number of completion (output) tokens, including reasoning and answer tokens combined. An omitted or null limit defaults to 8192 unless the model is excluded from that default; excluded models leave the limit to the serving engine. Explicit values and applied defaults are clamped to the model's max_completion_tokens metadata when that ceiling is set (see GET /v2/ai/openai/models). An omitted limit on an excluded model remains unset even when metadata declares a ceiling. Input and output together must fit the model's context window. Set an explicit limit when a bounded generation budget is required. For example, omitted or null limits default to 8192 for `zai-org/GLM-5.3` and `zai-org/GLM-5.3-Flash`. Hosted exclusions include `moonshotai/Kimi-K3`, `moonshotai/Kimi-K2.6`, `moonshotai/Kimi-K2.5`, `zai-org/GLM-5.2`, `zai-org/GLM-5.1-FP8`, `MiniMaxAI/MiniMax-M3-MXFP8`, `MiniMaxAI/MiniMax-M2.7`, `Qwen/Qwen3.8-27B`, `Qwen/Qwen3-235B-A22B`, `meta-llama/Llama-3.3-70B-Instruct`, `meta-llama/Meta-Llama-3.1-70B-Instruct`, `meta-llama/Meta-Llama-3.1-8B-Instruct` and `google/gemma-2b-it`. Legacy external and fine-tuned model IDs can also bypass the default; model discovery reports completion ceilings, not whether this default applies. Set an explicit limit for predictable behavior across models.
     */
    public function withMaxTokens(?int $maxTokens): self
    {
        $self = clone $this;
        $self['maxTokens'] = $maxTokens;

        return $self;
    }

    /**
     * This is an alternative to `top_p` that [many prefer](https://github.com/huggingface/transformers/issues/27670). Must be in [0, 1].
     */
    public function withMinP(float $minP): self
    {
        $self = clone $this;
        $self['minP'] = $minP;

        return $self;
    }

    /**
     * How strictly `region` is applied. `preferred` (the default when `region` is set) tries that region first and falls back to another when the model cannot be served there, so a request that would have succeeded still succeeds. `strict` pins the request: it is served from that region or it fails with a 422, never redirected to another region. Requires `region`.
     *
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }

    /**
     * The language model to chat with.
     */
    public function withModel(string $model): self
    {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * This will return multiple choices for you instead of a single chat completion.
     */
    public function withN(float $n): self
    {
        $self = clone $this;
        $self['n'] = $n;

        return $self;
    }

    /**
     * Higher values will penalize the model from repeating the same output tokens.
     */
    public function withPresencePenalty(float $presencePenalty): self
    {
        $self = clone $this;
        $self['presencePenalty'] = $presencePenalty;

        return $self;
    }

    /**
     * Controls the reasoning effort for models that support it. When set, the model spends more or less compute on internal reasoning before generating its response. Supported values: none, minimal, low, medium, high, xhigh, max. Not all models support all values; each model's accepted set is returned as `supported_reasoning_efforts` in the model list. An unsupported value is rejected with a 400 error naming the value and the supported set. When omitted, reasoning models use their default effort level. On the Responses API the same control is `reasoning.effort`.
     *
     * @param ReasoningEffort|value-of<ReasoningEffort> $reasoningEffort
     */
    public function withReasoningEffort(
        ReasoningEffort|string $reasoningEffort
    ): self {
        $self = clone $this;
        $self['reasoningEffort'] = $reasoningEffort;

        return $self;
    }

    /**
     * Optional data-residency region the request should be served from, using the same vocabulary as your account's Data Locality setting. Behavior depends on `mode`. Supported for Telnyx-hosted models only: a request routed to an external provider never passes through Telnyx model routing, so a region cannot be enforced for it. Omit for today's latency-based routing.
     *
     * @param Region|value-of<Region> $region
     */
    public function withRegion(Region|string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * Controls the format of the model output. `json_object` guarantees valid JSON output without defining a schema; `json_schema` constrains the output to the JSON schema you supply via the `json_schema` property and is the supported way to get guaranteed structured output on Telnyx-hosted models.
     *
     * @param ResponseFormatShape $responseFormat
     */
    public function withResponseFormat(
        ResponseFormatText|array|ResponseFormatJsonObject|ResponseFormatJsonSchemaParam $responseFormat,
    ): self {
        $self = clone $this;
        $self['responseFormat'] = $responseFormat;

        return $self;
    }

    /**
     * If specified, the system will make a best effort to sample deterministically, such that repeated requests with the same `seed` and parameters should return the same result.
     */
    public function withSeed(int $seed): self
    {
        $self = clone $this;
        $self['seed'] = $seed;

        return $self;
    }

    /**
     * The service tier to use for this request. Supported values vary by model; use `GET /v2/ai/openai/models` and inspect the model's `service_tiers` field. If omitted, Telnyx-hosted models use `default`.
     */
    public function withServiceTier(string $serviceTier): self
    {
        $self = clone $this;
        $self['serviceTier'] = $serviceTier;

        return $self;
    }

    /**
     * Up to 4 sequences where the API will stop generating further tokens. The returned text will not contain the stop sequence.
     *
     * @param StopShape $stop
     */
    public function withStop(string|array $stop): self
    {
        $self = clone $this;
        $self['stop'] = $stop;

        return $self;
    }

    /**
     * Whether or not to stream data-only server-sent events as they become available.
     */
    public function withStream(bool $stream): self
    {
        $self = clone $this;
        $self['stream'] = $stream;

        return $self;
    }

    /**
     * Adjusts the "creativity" of the model. Lower values make the model more deterministic and repetitive, while higher values make the model more random and creative.
     */
    public function withTemperature(float $temperature): self
    {
        $self = clone $this;
        $self['temperature'] = $temperature;

        return $self;
    }

    /**
     * @param ToolChoice|value-of<ToolChoice> $toolChoice
     */
    public function withToolChoice(ToolChoice|string $toolChoice): self
    {
        $self = clone $this;
        $self['toolChoice'] = $toolChoice;

        return $self;
    }

    /**
     * The `function` tool type follows the same schema as the [OpenAI Chat Completions API](https://platform.openai.com/docs/api-reference/chat). The `retrieval` tool type is unique to Telnyx. You may pass a list of [embedded storage buckets](https://developers.telnyx.com/api-reference/embeddings/embed-documents) for retrieval-augmented generation.
     *
     * @param list<ToolShape> $tools
     */
    public function withTools(array $tools): self
    {
        $self = clone $this;
        $self['tools'] = $tools;

        return $self;
    }

    /**
     * This is used with `logprobs`. An integer between 0 and 20 specifying the number of most likely tokens to return at each token position, each with an associated log probability.
     */
    public function withTopLogprobs(int $topLogprobs): self
    {
        $self = clone $this;
        $self['topLogprobs'] = $topLogprobs;

        return $self;
    }

    /**
     * An alternative or complement to `temperature`. This adjusts how many of the top possibilities to consider.
     */
    public function withTopP(float $topP): self
    {
        $self = clone $this;
        $self['topP'] = $topP;

        return $self;
    }

    /**
     * Setting this to `true` will allow the model to [explore more completion options](https://huggingface.co/blog/how-to-generate#beam-search). This is not supported by OpenAI.
     */
    public function withUseBeamSearch(bool $useBeamSearch): self
    {
        $self = clone $this;
        $self['useBeamSearch'] = $useBeamSearch;

        return $self;
    }
}
