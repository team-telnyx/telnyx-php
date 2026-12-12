<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool;

use Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\BridgeBeep;
use Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\CustomHeader;
use Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\Targets;
use Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\VoicemailDetection;
use Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\WarmTransferAcceptance;
use Telnyx\AI\Assistants\ScheduledEvents\SipRegion;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-import-type TargetsVariants from \Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\Targets
 * @phpstan-import-type TargetsShape from \Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\Targets
 * @phpstan-import-type BridgeBeepShape from \Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\BridgeBeep
 * @phpstan-import-type CustomHeaderShape from \Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\CustomHeader
 * @phpstan-import-type VoicemailDetectionShape from \Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\VoicemailDetection
 * @phpstan-import-type WarmTransferAcceptanceShape from \Telnyx\AI\Assistants\AssistantTool\InferenceEmbeddingTransferTool\Transfer\WarmTransferAcceptance
 *
 * @phpstan-type TransferShape = array{
 *   from: string,
 *   targets: TargetsShape,
 *   bridgeBeep?: null|BridgeBeep|BridgeBeepShape,
 *   customHeaders?: list<CustomHeader|CustomHeaderShape>|null,
 *   description?: string|null,
 *   dialTimeoutSecs?: int|null,
 *   diversion?: string|null,
 *   sipRegion?: null|SipRegion|value-of<SipRegion>,
 *   voicemailDetection?: null|VoicemailDetection|VoicemailDetectionShape,
 *   warmMessageDelayMs?: int|null,
 *   warmTransferAcceptance?: null|WarmTransferAcceptance|WarmTransferAcceptanceShape,
 *   warmTransferInstructions?: string|null,
 * }
 */
final class Transfer implements BaseModel
{
    /** @use SdkModel<TransferShape> */
    use SdkModel;

    /**
     * Number or SIP URI placing the call.
     */
    #[Required]
    public string $from;

    /**
     * The different possible targets of the transfer. The assistant will be able to choose one of the targets to transfer the call to. This can also be a dynamic variable string like `{{ targets }}` where `targets` is returned by the dynamic variables webhook and resolves to an array of target objects at runtime.
     *
     * @var TargetsVariants $targets
     */
    #[Required(union: Targets::class)]
    public string|array $targets;

    /**
     * Plays a short beep once the transfer completes and the calls are bridged, so the transfer destination knows the caller is now on the line. The warm transfer message plays before the bridge; this marks the moment the caller actually joins. Works with and without `warm_transfer_acceptance`.
     */
    #[Optional('bridge_beep')]
    public ?BridgeBeep $bridgeBeep;

    /**
     * Custom headers to be added to the SIP INVITE for the transfer command.
     *
     * @var list<CustomHeader>|null $customHeaders
     */
    #[Optional('custom_headers', list: CustomHeader::class)]
    public ?array $customHeaders;

    /**
     * A description of the transfer tool. By default, Telnyx generates this automatically based on the configured targets. Typically only set when importing an assistant from another provider that allowed a custom description; in that case the provided value is preserved. Most users should leave this empty and let Telnyx manage it.
     */
    #[Optional]
    public ?string $description;

    /**
     * How long, in seconds, the dialled destination may keep ringing before the transfer leg is hung up. Mirrors the Call Control dial command's `timeout_secs` (minimum 5, maximum 600); when omitted, the transfer default of 30 seconds applies. The warm-transfer acceptance `timeout_secs` is the separate post-answer consult timer.
     */
    #[Optional('dial_timeout_secs')]
    public ?int $dialTimeoutSecs;

    /**
     * The number the inbound call was received on, forwarded so an unverified non-Telnyx `from` can be used as the caller id -- typically to transfer out as the original caller by pairing `from: "{{telnyx_end_user_target}}"` with `diversion: "{{telnyx_agent_target}}"`. The caller id is only accepted while that number is still on an active inbound call to this `diversion` number, and the `diversion` number must be one you own or have verified.
     */
    #[Optional]
    public ?string $diversion;

    /**
     * SIP edge region the transfer leg egresses from (the Call Control dial command's `sip_region`). When omitted, the default `US` region is used; the platform validates the value.
     *
     * @var value-of<SipRegion>|null $sipRegion
     */
    #[Optional('sip_region', enum: SipRegion::class)]
    public ?string $sipRegion;

    /**
     * Configuration for voicemail detection (AMD - Answering Machine Detection) on the transferred call. Allows the assistant to detect when a voicemail system answers the transferred call and take appropriate action.
     */
    #[Optional('voicemail_detection')]
    public ?VoicemailDetection $voicemailDetection;

    /**
     * Optional delay in milliseconds before playing the warm message audio when the transferred call is answered. When set, the audio_url is not included in the dial command; instead, playback starts after the specified delay. When not set, existing behavior (audio_url in dial) is preserved.
     */
    #[Optional('warm_message_delay_ms', nullable: true)]
    public ?int $warmMessageDelayMs;

    /**
     * Requires the transfer destination to accept the call before the caller is bridged. When enabled, the assistant speaks privately with the destination after they answer — delivering the warm transfer message and asking whether they take the call — while the caller keeps hearing ringback. The assistant then finalizes the transfer with the built-in `complete_transfer` tool: an accept bridges the calls, a decline hangs up the destination and returns the assistant to the caller with the reason the destination gave. Requires either `warm_transfer_instructions` or a `message` on every target, otherwise the assistant fails to save. Only available for calls started with `ai_assistant_start`; single-caller conversations only (a conference or additional invited participants fall back to a regular warm transfer).
     */
    #[Optional('warm_transfer_acceptance')]
    public ?WarmTransferAcceptance $warmTransferAcceptance;

    /**
     * Natural language instructions for your agent for how to provide context for the transfer recipient.
     */
    #[Optional('warm_transfer_instructions')]
    public ?string $warmTransferInstructions;

    /**
     * `new Transfer()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Transfer::with(from: ..., targets: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Transfer)->withFrom(...)->withTargets(...)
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
     * @param TargetsShape $targets
     * @param BridgeBeep|BridgeBeepShape|null $bridgeBeep
     * @param list<CustomHeader|CustomHeaderShape>|null $customHeaders
     * @param SipRegion|value-of<SipRegion>|null $sipRegion
     * @param VoicemailDetection|VoicemailDetectionShape|null $voicemailDetection
     * @param WarmTransferAcceptance|WarmTransferAcceptanceShape|null $warmTransferAcceptance
     */
    public static function with(
        string $from,
        string|array $targets,
        int|Omitted|null $warmMessageDelayMs = Omitted::VALUE,
        BridgeBeep|array|null $bridgeBeep = null,
        ?array $customHeaders = null,
        ?string $description = null,
        ?int $dialTimeoutSecs = null,
        ?string $diversion = null,
        SipRegion|string|null $sipRegion = null,
        VoicemailDetection|array|null $voicemailDetection = null,
        WarmTransferAcceptance|array|null $warmTransferAcceptance = null,
        ?string $warmTransferInstructions = null,
    ): self {
        $self = new self;

        $self['from'] = $from;
        $self['targets'] = $targets;

        null !== $bridgeBeep && $self['bridgeBeep'] = $bridgeBeep;
        null !== $customHeaders && $self['customHeaders'] = $customHeaders;
        null !== $description && $self['description'] = $description;
        null !== $dialTimeoutSecs && $self['dialTimeoutSecs'] = $dialTimeoutSecs;
        null !== $diversion && $self['diversion'] = $diversion;
        null !== $sipRegion && $self['sipRegion'] = $sipRegion;
        null !== $voicemailDetection && $self['voicemailDetection'] = $voicemailDetection;
        Omitted::VALUE !== $warmMessageDelayMs && $self['warmMessageDelayMs'] = $warmMessageDelayMs;
        null !== $warmTransferAcceptance && $self['warmTransferAcceptance'] = $warmTransferAcceptance;
        null !== $warmTransferInstructions && $self['warmTransferInstructions'] = $warmTransferInstructions;

        return $self;
    }

    /**
     * Number or SIP URI placing the call.
     */
    public function withFrom(string $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * The different possible targets of the transfer. The assistant will be able to choose one of the targets to transfer the call to. This can also be a dynamic variable string like `{{ targets }}` where `targets` is returned by the dynamic variables webhook and resolves to an array of target objects at runtime.
     *
     * @param TargetsShape $targets
     */
    public function withTargets(string|array $targets): self
    {
        $self = clone $this;
        $self['targets'] = $targets;

        return $self;
    }

    /**
     * Plays a short beep once the transfer completes and the calls are bridged, so the transfer destination knows the caller is now on the line. The warm transfer message plays before the bridge; this marks the moment the caller actually joins. Works with and without `warm_transfer_acceptance`.
     *
     * @param BridgeBeep|BridgeBeepShape $bridgeBeep
     */
    public function withBridgeBeep(BridgeBeep|array $bridgeBeep): self
    {
        $self = clone $this;
        $self['bridgeBeep'] = $bridgeBeep;

        return $self;
    }

    /**
     * Custom headers to be added to the SIP INVITE for the transfer command.
     *
     * @param list<CustomHeader|CustomHeaderShape> $customHeaders
     */
    public function withCustomHeaders(array $customHeaders): self
    {
        $self = clone $this;
        $self['customHeaders'] = $customHeaders;

        return $self;
    }

    /**
     * A description of the transfer tool. By default, Telnyx generates this automatically based on the configured targets. Typically only set when importing an assistant from another provider that allowed a custom description; in that case the provided value is preserved. Most users should leave this empty and let Telnyx manage it.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How long, in seconds, the dialled destination may keep ringing before the transfer leg is hung up. Mirrors the Call Control dial command's `timeout_secs` (minimum 5, maximum 600); when omitted, the transfer default of 30 seconds applies. The warm-transfer acceptance `timeout_secs` is the separate post-answer consult timer.
     */
    public function withDialTimeoutSecs(int $dialTimeoutSecs): self
    {
        $self = clone $this;
        $self['dialTimeoutSecs'] = $dialTimeoutSecs;

        return $self;
    }

    /**
     * The number the inbound call was received on, forwarded so an unverified non-Telnyx `from` can be used as the caller id -- typically to transfer out as the original caller by pairing `from: "{{telnyx_end_user_target}}"` with `diversion: "{{telnyx_agent_target}}"`. The caller id is only accepted while that number is still on an active inbound call to this `diversion` number, and the `diversion` number must be one you own or have verified.
     */
    public function withDiversion(string $diversion): self
    {
        $self = clone $this;
        $self['diversion'] = $diversion;

        return $self;
    }

    /**
     * SIP edge region the transfer leg egresses from (the Call Control dial command's `sip_region`). When omitted, the default `US` region is used; the platform validates the value.
     *
     * @param SipRegion|value-of<SipRegion> $sipRegion
     */
    public function withSipRegion(SipRegion|string $sipRegion): self
    {
        $self = clone $this;
        $self['sipRegion'] = $sipRegion;

        return $self;
    }

    /**
     * Configuration for voicemail detection (AMD - Answering Machine Detection) on the transferred call. Allows the assistant to detect when a voicemail system answers the transferred call and take appropriate action.
     *
     * @param VoicemailDetection|VoicemailDetectionShape $voicemailDetection
     */
    public function withVoicemailDetection(
        VoicemailDetection|array $voicemailDetection
    ): self {
        $self = clone $this;
        $self['voicemailDetection'] = $voicemailDetection;

        return $self;
    }

    /**
     * Optional delay in milliseconds before playing the warm message audio when the transferred call is answered. When set, the audio_url is not included in the dial command; instead, playback starts after the specified delay. When not set, existing behavior (audio_url in dial) is preserved.
     */
    public function withWarmMessageDelayMs(?int $warmMessageDelayMs): self
    {
        $self = clone $this;
        $self['warmMessageDelayMs'] = $warmMessageDelayMs;

        return $self;
    }

    /**
     * Requires the transfer destination to accept the call before the caller is bridged. When enabled, the assistant speaks privately with the destination after they answer — delivering the warm transfer message and asking whether they take the call — while the caller keeps hearing ringback. The assistant then finalizes the transfer with the built-in `complete_transfer` tool: an accept bridges the calls, a decline hangs up the destination and returns the assistant to the caller with the reason the destination gave. Requires either `warm_transfer_instructions` or a `message` on every target, otherwise the assistant fails to save. Only available for calls started with `ai_assistant_start`; single-caller conversations only (a conference or additional invited participants fall back to a regular warm transfer).
     *
     * @param WarmTransferAcceptance|WarmTransferAcceptanceShape $warmTransferAcceptance
     */
    public function withWarmTransferAcceptance(
        WarmTransferAcceptance|array $warmTransferAcceptance
    ): self {
        $self = clone $this;
        $self['warmTransferAcceptance'] = $warmTransferAcceptance;

        return $self;
    }

    /**
     * Natural language instructions for your agent for how to provide context for the transfer recipient.
     */
    public function withWarmTransferInstructions(
        string $warmTransferInstructions
    ): self {
        $self = clone $this;
        $self['warmTransferInstructions'] = $warmTransferInstructions;

        return $self;
    }
}
