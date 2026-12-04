<?php

declare(strict_types=1);

namespace Telnyx\AI\Conversations\Quality;

use Telnyx\AI\Conversations\Quality\ConversationQuality\EndReason;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Per-call quality record of an AI Assistant voice call. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
 *
 * @phpstan-type ConversationQualityShape = array{
 *   assistantID: string,
 *   assistantTurnCount: int,
 *   assistantVersionID: string|null,
 *   conversationID: string,
 *   durationMs: int,
 *   endReason: EndReason|value-of<EndReason>,
 *   endedAt: \DateTimeInterface,
 *   errorCount: int,
 *   llmFailure: bool,
 *   loopDetected: bool,
 *   maxRepeatedReplies: int,
 *   responseLatencyP50Ms: int|null,
 *   responseLatencyP95Ms: int|null,
 *   silenceTimeoutCount: int,
 *   startedAt: \DateTimeInterface,
 *   sttFailure: bool,
 *   taskSuccess: bool|null,
 *   timeToFirstSpeechMs: int|null,
 *   ttsFailure: bool,
 *   userTurnCount: int,
 * }
 */
final class ConversationQuality implements BaseModel
{
    /** @use SdkModel<ConversationQualityShape> */
    use SdkModel;

    /**
     * ID of the assistant that handled the call.
     */
    #[Required('assistant_id')]
    public string $assistantID;

    /**
     * Spoken assistant replies.
     */
    #[Required('assistant_turn_count')]
    public int $assistantTurnCount;

    /**
     * Assistant version the call ran, when known.
     */
    #[Required('assistant_version_id')]
    public ?string $assistantVersionID;

    /**
     * ID of the conversation.
     */
    #[Required('conversation_id')]
    public string $conversationID;

    /**
     * Call duration in milliseconds.
     */
    #[Required('duration_ms')]
    public int $durationMs;

    /**
     * Why the call ended. `timeout` covers both the user idle timeout and the maximum call duration.
     *
     * @var value-of<EndReason> $endReason
     */
    #[Required('end_reason', enum: EndReason::class)]
    public string $endReason;

    /**
     * When the call ended.
     */
    #[Required('ended_at')]
    public \DateTimeInterface $endedAt;

    /**
     * Errors reported during the call, including the one that ended it.
     */
    #[Required('error_count')]
    public int $errorCount;

    /**
     * The language model failed at least once.
     */
    #[Required('llm_failure')]
    public bool $llmFailure;

    /**
     * The assistant gave 3 or more near-identical replies in a row.
     */
    #[Required('loop_detected')]
    public bool $loopDetected;

    /**
     * Longest run of consecutive near-identical assistant replies.
     */
    #[Required('max_repeated_replies')]
    public int $maxRepeatedReplies;

    /**
     * Median time from the end of the caller's speech to the start of the assistant's reply; null without such a reply.
     */
    #[Required('response_latency_p50_ms')]
    public ?int $responseLatencyP50Ms;

    /**
     * 95th percentile (nearest rank) of the same response latency; null without such a reply.
     */
    #[Required('response_latency_p95_ms')]
    public ?int $responseLatencyP95Ms;

    /**
     * User-silence timeouts hit: idle re-prompts plus the idle hangup.
     */
    #[Required('silence_timeout_count')]
    public int $silenceTimeoutCount;

    /**
     * When the assistant started.
     */
    #[Required('started_at')]
    public \DateTimeInterface $startedAt;

    /**
     * Speech-to-text failed at least once.
     */
    #[Required('stt_failure')]
    public bool $sttFailure;

    /**
     * From the conversation's latest completed insight whose result has a boolean `task_success` field; null until such an insight exists.
     */
    #[Required('task_success')]
    public ?bool $taskSuccess;

    /**
     * Time from the start request to the first assistant audio sent to the call; null when not measured (the assistant never spoke, or a Realtime WebSocket session).
     */
    #[Required('time_to_first_speech_ms')]
    public ?int $timeToFirstSpeechMs;

    /**
     * Text-to-speech failed at least once.
     */
    #[Required('tts_failure')]
    public bool $ttsFailure;

    /**
     * Caller utterances transcribed to non-empty text.
     */
    #[Required('user_turn_count')]
    public int $userTurnCount;

    /**
     * `new ConversationQuality()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConversationQuality::with(
     *   assistantID: ...,
     *   assistantTurnCount: ...,
     *   assistantVersionID: ...,
     *   conversationID: ...,
     *   durationMs: ...,
     *   endReason: ...,
     *   endedAt: ...,
     *   errorCount: ...,
     *   llmFailure: ...,
     *   loopDetected: ...,
     *   maxRepeatedReplies: ...,
     *   responseLatencyP50Ms: ...,
     *   responseLatencyP95Ms: ...,
     *   silenceTimeoutCount: ...,
     *   startedAt: ...,
     *   sttFailure: ...,
     *   taskSuccess: ...,
     *   timeToFirstSpeechMs: ...,
     *   ttsFailure: ...,
     *   userTurnCount: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConversationQuality)
     *   ->withAssistantID(...)
     *   ->withAssistantTurnCount(...)
     *   ->withAssistantVersionID(...)
     *   ->withConversationID(...)
     *   ->withDurationMs(...)
     *   ->withEndReason(...)
     *   ->withEndedAt(...)
     *   ->withErrorCount(...)
     *   ->withLlmFailure(...)
     *   ->withLoopDetected(...)
     *   ->withMaxRepeatedReplies(...)
     *   ->withResponseLatencyP50Ms(...)
     *   ->withResponseLatencyP95Ms(...)
     *   ->withSilenceTimeoutCount(...)
     *   ->withStartedAt(...)
     *   ->withSttFailure(...)
     *   ->withTaskSuccess(...)
     *   ->withTimeToFirstSpeechMs(...)
     *   ->withTtsFailure(...)
     *   ->withUserTurnCount(...)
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
     * @param EndReason|value-of<EndReason> $endReason
     */
    public static function with(
        string $assistantID,
        int $assistantTurnCount,
        ?string $assistantVersionID,
        string $conversationID,
        int $durationMs,
        EndReason|string $endReason,
        \DateTimeInterface $endedAt,
        int $errorCount,
        bool $llmFailure,
        bool $loopDetected,
        int $maxRepeatedReplies,
        ?int $responseLatencyP50Ms,
        ?int $responseLatencyP95Ms,
        int $silenceTimeoutCount,
        \DateTimeInterface $startedAt,
        bool $sttFailure,
        ?bool $taskSuccess,
        ?int $timeToFirstSpeechMs,
        bool $ttsFailure,
        int $userTurnCount,
    ): self {
        $self = new self;

        $self['assistantID'] = $assistantID;
        $self['assistantTurnCount'] = $assistantTurnCount;
        $self['assistantVersionID'] = $assistantVersionID;
        $self['conversationID'] = $conversationID;
        $self['durationMs'] = $durationMs;
        $self['endReason'] = $endReason;
        $self['endedAt'] = $endedAt;
        $self['errorCount'] = $errorCount;
        $self['llmFailure'] = $llmFailure;
        $self['loopDetected'] = $loopDetected;
        $self['maxRepeatedReplies'] = $maxRepeatedReplies;
        $self['responseLatencyP50Ms'] = $responseLatencyP50Ms;
        $self['responseLatencyP95Ms'] = $responseLatencyP95Ms;
        $self['silenceTimeoutCount'] = $silenceTimeoutCount;
        $self['startedAt'] = $startedAt;
        $self['sttFailure'] = $sttFailure;
        $self['taskSuccess'] = $taskSuccess;
        $self['timeToFirstSpeechMs'] = $timeToFirstSpeechMs;
        $self['ttsFailure'] = $ttsFailure;
        $self['userTurnCount'] = $userTurnCount;

        return $self;
    }

    /**
     * ID of the assistant that handled the call.
     */
    public function withAssistantID(string $assistantID): self
    {
        $self = clone $this;
        $self['assistantID'] = $assistantID;

        return $self;
    }

    /**
     * Spoken assistant replies.
     */
    public function withAssistantTurnCount(int $assistantTurnCount): self
    {
        $self = clone $this;
        $self['assistantTurnCount'] = $assistantTurnCount;

        return $self;
    }

    /**
     * Assistant version the call ran, when known.
     */
    public function withAssistantVersionID(?string $assistantVersionID): self
    {
        $self = clone $this;
        $self['assistantVersionID'] = $assistantVersionID;

        return $self;
    }

    /**
     * ID of the conversation.
     */
    public function withConversationID(string $conversationID): self
    {
        $self = clone $this;
        $self['conversationID'] = $conversationID;

        return $self;
    }

    /**
     * Call duration in milliseconds.
     */
    public function withDurationMs(int $durationMs): self
    {
        $self = clone $this;
        $self['durationMs'] = $durationMs;

        return $self;
    }

    /**
     * Why the call ended. `timeout` covers both the user idle timeout and the maximum call duration.
     *
     * @param EndReason|value-of<EndReason> $endReason
     */
    public function withEndReason(EndReason|string $endReason): self
    {
        $self = clone $this;
        $self['endReason'] = $endReason;

        return $self;
    }

    /**
     * When the call ended.
     */
    public function withEndedAt(\DateTimeInterface $endedAt): self
    {
        $self = clone $this;
        $self['endedAt'] = $endedAt;

        return $self;
    }

    /**
     * Errors reported during the call, including the one that ended it.
     */
    public function withErrorCount(int $errorCount): self
    {
        $self = clone $this;
        $self['errorCount'] = $errorCount;

        return $self;
    }

    /**
     * The language model failed at least once.
     */
    public function withLlmFailure(bool $llmFailure): self
    {
        $self = clone $this;
        $self['llmFailure'] = $llmFailure;

        return $self;
    }

    /**
     * The assistant gave 3 or more near-identical replies in a row.
     */
    public function withLoopDetected(bool $loopDetected): self
    {
        $self = clone $this;
        $self['loopDetected'] = $loopDetected;

        return $self;
    }

    /**
     * Longest run of consecutive near-identical assistant replies.
     */
    public function withMaxRepeatedReplies(int $maxRepeatedReplies): self
    {
        $self = clone $this;
        $self['maxRepeatedReplies'] = $maxRepeatedReplies;

        return $self;
    }

    /**
     * Median time from the end of the caller's speech to the start of the assistant's reply; null without such a reply.
     */
    public function withResponseLatencyP50Ms(?int $responseLatencyP50Ms): self
    {
        $self = clone $this;
        $self['responseLatencyP50Ms'] = $responseLatencyP50Ms;

        return $self;
    }

    /**
     * 95th percentile (nearest rank) of the same response latency; null without such a reply.
     */
    public function withResponseLatencyP95Ms(?int $responseLatencyP95Ms): self
    {
        $self = clone $this;
        $self['responseLatencyP95Ms'] = $responseLatencyP95Ms;

        return $self;
    }

    /**
     * User-silence timeouts hit: idle re-prompts plus the idle hangup.
     */
    public function withSilenceTimeoutCount(int $silenceTimeoutCount): self
    {
        $self = clone $this;
        $self['silenceTimeoutCount'] = $silenceTimeoutCount;

        return $self;
    }

    /**
     * When the assistant started.
     */
    public function withStartedAt(\DateTimeInterface $startedAt): self
    {
        $self = clone $this;
        $self['startedAt'] = $startedAt;

        return $self;
    }

    /**
     * Speech-to-text failed at least once.
     */
    public function withSttFailure(bool $sttFailure): self
    {
        $self = clone $this;
        $self['sttFailure'] = $sttFailure;

        return $self;
    }

    /**
     * From the conversation's latest completed insight whose result has a boolean `task_success` field; null until such an insight exists.
     */
    public function withTaskSuccess(?bool $taskSuccess): self
    {
        $self = clone $this;
        $self['taskSuccess'] = $taskSuccess;

        return $self;
    }

    /**
     * Time from the start request to the first assistant audio sent to the call; null when not measured (the assistant never spoke, or a Realtime WebSocket session).
     */
    public function withTimeToFirstSpeechMs(?int $timeToFirstSpeechMs): self
    {
        $self = clone $this;
        $self['timeToFirstSpeechMs'] = $timeToFirstSpeechMs;

        return $self;
    }

    /**
     * Text-to-speech failed at least once.
     */
    public function withTtsFailure(bool $ttsFailure): self
    {
        $self = clone $this;
        $self['ttsFailure'] = $ttsFailure;

        return $self;
    }

    /**
     * Caller utterances transcribed to non-empty text.
     */
    public function withUserTurnCount(int $userTurnCount): self
    {
        $self = clone $this;
        $self['userTurnCount'] = $userTurnCount;

        return $self;
    }
}
