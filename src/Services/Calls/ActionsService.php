<?php

declare(strict_types=1);

namespace Telnyx\Services\Calls;

use Telnyx\AI\Assistants\Assistant;
use Telnyx\Calls\Actions\ActionAddAIAssistantMessagesResponse;
use Telnyx\Calls\Actions\ActionAnswerParams\DeepfakeDetection;
use Telnyx\Calls\Actions\ActionAnswerParams\PreferredCodecs;
use Telnyx\Calls\Actions\ActionAnswerParams\Record;
use Telnyx\Calls\Actions\ActionAnswerParams\RecordChannels;
use Telnyx\Calls\Actions\ActionAnswerParams\RecordFormat;
use Telnyx\Calls\Actions\ActionAnswerParams\RecordRedaction;
use Telnyx\Calls\Actions\ActionAnswerParams\RecordTrack;
use Telnyx\Calls\Actions\ActionAnswerParams\RecordTrim;
use Telnyx\Calls\Actions\ActionAnswerParams\StreamTrack;
use Telnyx\Calls\Actions\ActionAnswerParams\WebhookRetriesPolicy;
use Telnyx\Calls\Actions\ActionAnswerParams\WebhookURLMethod;
use Telnyx\Calls\Actions\ActionAnswerParams\WebhookURLsMethod;
use Telnyx\Calls\Actions\ActionAnswerResponse;
use Telnyx\Calls\Actions\ActionBridgeParams\MuteDtmf;
use Telnyx\Calls\Actions\ActionBridgeParams\ParkAfterUnbridge;
use Telnyx\Calls\Actions\ActionBridgeParams\Ringtone;
use Telnyx\Calls\Actions\ActionBridgeResponse;
use Telnyx\Calls\Actions\ActionEnqueueResponse;
use Telnyx\Calls\Actions\ActionGatherResponse;
use Telnyx\Calls\Actions\ActionGatherUsingAIParams\MessageHistory;
use Telnyx\Calls\Actions\ActionGatherUsingAIResponse;
use Telnyx\Calls\Actions\ActionGatherUsingAudioResponse;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\Language;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\PayloadType;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\ServiceLevel;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakResponse;
use Telnyx\Calls\Actions\ActionHangupResponse;
use Telnyx\Calls\Actions\ActionJoinAIAssistantResponse;
use Telnyx\Calls\Actions\ActionLeaveQueueResponse;
use Telnyx\Calls\Actions\ActionPauseRecordingResponse;
use Telnyx\Calls\Actions\ActionPayParams\PaymentMethod;
use Telnyx\Calls\Actions\ActionPayParams\Prompts;
use Telnyx\Calls\Actions\ActionPayParams\TransactionType;
use Telnyx\Calls\Actions\ActionPayParams\ValidCardType;
use Telnyx\Calls\Actions\ActionPayParams\VoiceSettings;
use Telnyx\Calls\Actions\ActionPayResponse;
use Telnyx\Calls\Actions\ActionReferResponse;
use Telnyx\Calls\Actions\ActionRejectParams\Cause;
use Telnyx\Calls\Actions\ActionRejectResponse;
use Telnyx\Calls\Actions\ActionResumeRecordingResponse;
use Telnyx\Calls\Actions\ActionSendDtmfResponse;
use Telnyx\Calls\Actions\ActionSendSipInfoResponse;
use Telnyx\Calls\Actions\ActionSpeakParams\TargetLegs;
use Telnyx\Calls\Actions\ActionSpeakResponse;
use Telnyx\Calls\Actions\ActionStartAIAssistantResponse;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\ConversationRelaySettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\TranscriptionEngine;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\AwsVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\AzureVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\ElevenLabsVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\InworldVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\MinimaxVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\ResembleVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\SonioxVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\TelnyxVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\XAIVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayResponse;
use Telnyx\Calls\Actions\ActionStartForkingParams\StreamType;
use Telnyx\Calls\Actions\ActionStartForkingResponse;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\Direction;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\NoiseSuppressionEngine;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\NoiseSuppressionEngineConfig;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionResponse;
use Telnyx\Calls\Actions\ActionStartPlaybackParams\AudioType;
use Telnyx\Calls\Actions\ActionStartPlaybackResponse;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Channels;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Format;
use Telnyx\Calls\Actions\ActionStartRecordingParams\RecordingTrack;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Redaction;
use Telnyx\Calls\Actions\ActionStartRecordingParams\TranscriptionLanguage;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Trim;
use Telnyx\Calls\Actions\ActionStartRecordingResponse;
use Telnyx\Calls\Actions\ActionStartSiprecParams\SiprecTrack;
use Telnyx\Calls\Actions\ActionStartSiprecParams\SipTransport;
use Telnyx\Calls\Actions\ActionStartSiprecResponse;
use Telnyx\Calls\Actions\ActionStartStreamingParams\CustomParameter;
use Telnyx\Calls\Actions\ActionStartStreamingResponse;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig\TranscriptionEngineHumainConfig;
use Telnyx\Calls\Actions\ActionStartTranscriptionResponse;
use Telnyx\Calls\Actions\ActionStopAIAssistantResponse;
use Telnyx\Calls\Actions\ActionStopConversationRelayResponse;
use Telnyx\Calls\Actions\ActionStopForkingResponse;
use Telnyx\Calls\Actions\ActionStopGatherResponse;
use Telnyx\Calls\Actions\ActionStopNoiseSuppressionResponse;
use Telnyx\Calls\Actions\ActionStopPlaybackResponse;
use Telnyx\Calls\Actions\ActionStopRecordingResponse;
use Telnyx\Calls\Actions\ActionStopSiprecResponse;
use Telnyx\Calls\Actions\ActionStopStreamingResponse;
use Telnyx\Calls\Actions\ActionStopTranscriptionResponse;
use Telnyx\Calls\Actions\ActionSwitchSupervisorRoleParams\Role;
use Telnyx\Calls\Actions\ActionSwitchSupervisorRoleResponse;
use Telnyx\Calls\Actions\ActionTransferParams\AnsweringMachineDetection;
use Telnyx\Calls\Actions\ActionTransferParams\AnsweringMachineDetectionConfig;
use Telnyx\Calls\Actions\ActionTransferParams\MediaEncryption;
use Telnyx\Calls\Actions\ActionTransferParams\Privacy;
use Telnyx\Calls\Actions\ActionTransferParams\SipRegion;
use Telnyx\Calls\Actions\ActionTransferParams\SipTransportProtocol;
use Telnyx\Calls\Actions\ActionTransferResponse;
use Telnyx\Calls\Actions\ActionUpdateClientStateResponse;
use Telnyx\Calls\Actions\AIAssistantJoinParticipant;
use Telnyx\Calls\Actions\ConversationRelayInterruptible;
use Telnyx\Calls\Actions\ConversationRelayTranscriptionEngineConfig;
use Telnyx\Calls\Actions\DeepgramFluxConfig;
use Telnyx\Calls\Actions\DeepgramFluxMultiConfig;
use Telnyx\Calls\Actions\DeepgramNova2Config;
use Telnyx\Calls\Actions\DeepgramNova2SpecialtyConfig;
use Telnyx\Calls\Actions\DeepgramNova3Config;
use Telnyx\Calls\Actions\DeepgramNova3MedicalConfig;
use Telnyx\Calls\Actions\GoogleTranscriptionLanguage;
use Telnyx\Calls\Actions\InterruptionSettings;
use Telnyx\Calls\Actions\TranscriptionConfig;
use Telnyx\Calls\Actions\TranscriptionEngineAConfig;
use Telnyx\Calls\Actions\TranscriptionEngineAssemblyaiConfig;
use Telnyx\Calls\Actions\TranscriptionEngineAzureConfig;
use Telnyx\Calls\Actions\TranscriptionEngineBConfig;
use Telnyx\Calls\Actions\TranscriptionEngineCohereConfig;
use Telnyx\Calls\Actions\TranscriptionEngineCommunityConfig;
use Telnyx\Calls\Actions\TranscriptionEngineFishAudioConfig;
use Telnyx\Calls\Actions\TranscriptionEngineGoogleConfig;
use Telnyx\Calls\Actions\TranscriptionEngineParakeetConfig;
use Telnyx\Calls\Actions\TranscriptionEngineReson8Config;
use Telnyx\Calls\Actions\TranscriptionEngineSonioxConfig;
use Telnyx\Calls\Actions\TranscriptionEngineSpeechmaticsConfig;
use Telnyx\Calls\Actions\TranscriptionEngineTelnyxConfig;
use Telnyx\Calls\Actions\TranscriptionEngineXaiConfig;
use Telnyx\Calls\Actions\TranscriptionStartRequest;
use Telnyx\Calls\CallAssistantRequest;
use Telnyx\Calls\ConversationRelayEmbeddedConfig;
use Telnyx\Calls\ConversationRelayInterruptionSettings;
use Telnyx\Calls\ConversationRelayLanguage;
use Telnyx\Calls\CustomSipHeader;
use Telnyx\Calls\DialogflowConfig;
use Telnyx\Calls\SipHeader;
use Telnyx\Calls\SoundModifications;
use Telnyx\Calls\StreamBidirectionalCodec;
use Telnyx\Calls\StreamBidirectionalMode;
use Telnyx\Calls\StreamBidirectionalSamplingRate;
use Telnyx\Calls\StreamBidirectionalTargetLegs;
use Telnyx\Calls\StreamCodec;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Calls\ActionsContract;
use Telnyx\XaiVoiceSettings as XaiVoiceSettings2;

/**
 * Call Control command operations.
 *
 * @phpstan-import-type MessageShape from \Telnyx\Calls\Actions\ActionAddAIAssistantMessagesParams\Message
 * @phpstan-import-type ConversationRelayEmbeddedConfigShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig
 * @phpstan-import-type DeepfakeDetectionShape from \Telnyx\Calls\Actions\ActionAnswerParams\DeepfakeDetection
 * @phpstan-import-type TranscriptionStartRequestShape from \Telnyx\Calls\Actions\TranscriptionStartRequest
 * @phpstan-import-type WebhookRetriesPolicyShape from \Telnyx\Calls\Actions\ActionAnswerParams\WebhookRetriesPolicy
 * @phpstan-import-type AssistantShape from \Telnyx\AI\Assistants\Assistant
 * @phpstan-import-type MessageHistoryShape from \Telnyx\Calls\Actions\ActionGatherUsingAIParams\MessageHistory
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Calls\Actions\ActionGatherUsingAIParams\VoiceSettings
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\VoiceSettings as VoiceSettingsShape1
 * @phpstan-import-type PostalCodeShape from \Telnyx\Calls\Actions\ActionPayParams\PostalCode
 * @phpstan-import-type PromptsShape from \Telnyx\Calls\Actions\ActionPayParams\Prompts
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Calls\Actions\ActionPayParams\VoiceSettings as VoiceSettingsShape2
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Calls\Actions\ActionSpeakParams\VoiceSettings as VoiceSettingsShape3
 * @phpstan-import-type MessageHistoryShape from \Telnyx\Calls\Actions\ActionStartAIAssistantParams\MessageHistory as MessageHistoryShape1
 * @phpstan-import-type AssistantShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\Assistant as AssistantShape1
 * @phpstan-import-type ConversationRelaySettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\ConversationRelaySettings
 * @phpstan-import-type ConversationRelayInterruptionSettingsShape from \Telnyx\Calls\ConversationRelayInterruptionSettings
 * @phpstan-import-type ConversationRelayLanguageShape from \Telnyx\Calls\ConversationRelayLanguage
 * @phpstan-import-type ConversationRelayTranscriptionEngineConfigShape from \Telnyx\Calls\Actions\ConversationRelayTranscriptionEngineConfig
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings as VoiceSettingsShape4
 * @phpstan-import-type NoiseSuppressionEngineConfigShape from \Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\NoiseSuppressionEngineConfig
 * @phpstan-import-type CustomParameterShape from \Telnyx\Calls\Actions\ActionStartStreamingParams\CustomParameter
 * @phpstan-import-type DialogflowConfigShape from \Telnyx\Calls\DialogflowConfig
 * @phpstan-import-type TranscriptionEngineConfigShape from \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig
 * @phpstan-import-type AnsweringMachineDetectionConfigShape from \Telnyx\Calls\Actions\ActionTransferParams\AnsweringMachineDetectionConfig
 * @phpstan-import-type WebhookRetriesPolicyShape from \Telnyx\Calls\Actions\ActionTransferParams\WebhookRetriesPolicy as WebhookRetriesPolicyShape1
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 * @phpstan-import-type CallAssistantRequestShape from \Telnyx\Calls\CallAssistantRequest
 * @phpstan-import-type CustomSipHeaderShape from \Telnyx\Calls\CustomSipHeader
 * @phpstan-import-type SipHeaderShape from \Telnyx\Calls\SipHeader
 * @phpstan-import-type SoundModificationsShape from \Telnyx\Calls\SoundModifications
 * @phpstan-import-type InterruptionSettingsShape from \Telnyx\Calls\Actions\InterruptionSettings
 * @phpstan-import-type TranscriptionConfigShape from \Telnyx\Calls\Actions\TranscriptionConfig
 * @phpstan-import-type AIAssistantJoinParticipantShape from \Telnyx\Calls\Actions\AIAssistantJoinParticipant
 * @phpstan-import-type LoopcountShape from \Telnyx\Calls\Actions\Loopcount
 */
final class ActionsService implements ActionsContract
{
    /**
     * @api
     */
    public ActionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ActionsRawService($client);
    }

    /**
     * @api
     *
     * Add messages to the conversation started by an AI assistant on the call.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param list<MessageShape> $messages the messages to add to the conversation
     * @param bool $triggerResponse When `true`, the injected messages immediately trigger an assistant response/turn instead of waiting for the next natural turn or idle timeout. This may interrupt a user who is still speaking. How the turn starts depends on the last message in `messages`: if it is a `user` message, the assistant responds to that message as if the caller had said it, whether or not `trigger_response` is set. Any other last role (`system`, `developer`, `assistant`, `tool`) starts a turn with no new user input, as after a long silence. When `trigger_response` is not set, a payload that does not end in a `user` message is context only and does not start a turn. GPT Live models (`openai/gpt-live-*`) do not support a forced mid-session turn: injected `system`, `developer`, and `assistant` content is appended to the Live session's instructions and the model brings it into its next turn on its own; an injected `tool` record is not forwarded to the Live session, so it stays context only and never reaches the Live model. Any of `user`, `system`, `developer`, or `assistant` is the supported way to get content into the Live session.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addAIAssistantMessages(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?array $messages = null,
        bool $triggerResponse = false,
        RequestOptions|array|null $requestOptions = null,
    ): ActionAddAIAssistantMessagesResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'messages' => $messages ?? Omitted::VALUE,
                'triggerResponse' => $triggerResponse,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->addAIAssistantMessages($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Answer an incoming call. You must issue this command before executing subsequent commands on an incoming call.
     *
     * To answer with an AI assistant, include `assistant.id` and any per-call overrides in the `assistant` object. Telnyx attempts to warm up the assistant before answering the call, then starts the assistant automatically when the call is answered. Do not also send `ai_assistant_start` for this flow. The HTTP success response can arrive before the call is answered; use the `call.answered` webhook to track the answer. If warm-up fails, Telnyx falls back to starting the assistant after answering.
     *
     * When `assistant.id` is supplied, obtain the conversation ID from `data.payload.conversation_id` in the [call.conversation.created](/api-reference/callbacks/call-conversation-created) webhook and correlate it using `data.payload.call_control_id`. The `answer` HTTP response does not include `conversation_id`. The created event is emitted during assistant startup and does not indicate that the assistant is ready to speak.
     *
     * Set the assistant voice with `assistant.voice_settings.voice` and speech-to-text settings with `assistant.transcription`. You can reuse one stored assistant with different per-call settings. Warm-up prepares assistant configuration and dependencies; it does not wait for the greeting audio to be ready or guarantee zero silence after answer. A plain `answer` followed by `ai_assistant_start` performs assistant startup after the call has already been answered.
     *
     * **Expected Webhooks:**
     *
     * - `call.answered`
     * - `call.conversation.created` when the requested assistant conversation is created
     * - `call.hold` and `call.unhold` if the call is held/unheld
     * - `call.deepfake_detection.result` if `deepfake_detection` was enabled
     * - `call.deepfake_detection.error` if `deepfake_detection` was enabled and an error occurred
     * - `streaming.started`, `streaming.stopped` or `streaming.failed` if `stream_url` was set
     *
     * When the `record` parameter is set to `record-from-answer`, the response will include a `recording_id` field.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param CallAssistantRequest|CallAssistantRequestShape $assistant AI Assistant configuration and per-call overrides. All fields except `id` are optional. Omitted assistant fields use the stored configuration. Supplied `voice_settings` and `transcription` objects replace their stored objects rather than merging individual settings; include every setting you want to retain. `dynamic_variables` are merged, with request values taking precedence.
     * @param string $billingGroupID Use this field to set the Billing Group ID for the call. Must be a valid and existing Billing Group ID.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape $conversationRelayConfig Starts a Conversation Relay session automatically when the answered/dialed call is answered. This embedded shape is supported on `answer` and `dial`. It uses public field names (`url`, `dtmf_detection`, `greeting`, `voice`, `language`, etc.) and maps them to the underlying Conversation Relay action. `client_state`, `tts_language`, and `transcription_language` inside this object are ignored; use the parent command's `client_state` and `command_id` fields instead.
     * @param list<CustomSipHeader|CustomSipHeaderShape> $customHeaders custom headers to be added to the SIP INVITE response
     * @param DeepfakeDetection|DeepfakeDetectionShape $deepfakeDetection Enables deepfake detection on the call. When enabled, audio from the remote party is streamed to a detection service that analyzes whether the voice is AI-generated. Results are delivered via the `call.deepfake_detection.result` webhook.
     * @param bool $enableReconnect Whether Telnyx reconnects to `stream_url` when the WebSocket connection drops unexpectedly. A reconnect uses the same `stream_url`, including its query string, and the same authentication token. Telnyx currently makes up to 4 connection attempts per disconnect, over several seconds. If the connection can't be restored, Telnyx sends a `streaming.failed` webhook and the call continues. When `false`, a disconnect ends the stream; if streaming had already started, Telnyx sends `streaming.stopped` instead of `streaming.failed`. See [Reconnects](https://developers.telnyx.com/docs/voice/programmable-voice/media-streaming#reconnects).
     * @param PreferredCodecs|value-of<PreferredCodecs> $preferredCodecs the list of comma-separated codecs in a preferred order for the forked media to be received
     * @param Record|value-of<Record> $record Start recording automatically after an event. Disabled by default.
     * @param RecordChannels|value-of<RecordChannels> $recordChannels defines which channel should be recorded ('single' or 'dual') when `record` is specified
     * @param string $recordCustomFileName The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     * @param RecordFormat|value-of<RecordFormat> $recordFormat defines the format of the recording ('wav' or 'mp3') when `record` is specified
     * @param int $recordMaxLength Defines the maximum length for the recording in seconds when `record` is specified. The minimum value is 0. The maximum value is 43200. The default value is 0 (infinite).
     * @param list<RecordRedaction|value-of<RecordRedaction>> $recordRedaction Applies to the recording started with `record`. Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     * @param int $recordTimeoutSecs The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected when `record` is specified. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     * @param RecordTrack|value-of<RecordTrack> $recordTrack The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     * @param RecordTrim|value-of<RecordTrim> $recordTrim when set to `trim-silence`, silence will be removed from the beginning and end of the recording
     * @param bool $sendSilenceWhenIdle generate silence RTP packets when no transmission available
     * @param list<SipHeader|SipHeaderShape> $sipHeaders SIP headers to be added to the SIP INVITE response. Currently only User-to-User header is supported.
     * @param SoundModifications|SoundModificationsShape $soundModifications use this field to modify sound effects, for example adjust the pitch
     * @param StreamBidirectionalCodec|value-of<StreamBidirectionalCodec> $streamBidirectionalCodec Indicates codec for bidirectional streaming RTP payloads. Used only with stream_bidirectional_mode=rtp. Case sensitive.
     * @param StreamBidirectionalMode|value-of<StreamBidirectionalMode> $streamBidirectionalMode configures method of bidirectional streaming (mp3, rtp)
     * @param StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs> $streamBidirectionalTargetLegs specifies which call legs should receive the bidirectional stream audio
     * @param StreamCodec|value-of<StreamCodec> $streamCodec Specifies the codec to be used for the streamed audio. When set to 'default' or when transcoding is not possible, the codec from the call will be used.
     * @param StreamTrack|value-of<StreamTrack> $streamTrack specifies which track should be streamed
     * @param string $streamURL the destination WebSocket address where the stream is going to be delivered
     * @param bool $transcription Enable standalone call transcription upon call answer. The default value is false. Configure this feature with `transcription_config`. To configure speech recognition for an AI assistant, use `assistant.transcription` instead.
     * @param TranscriptionStartRequest|TranscriptionStartRequestShape $transcriptionConfig
     * @param array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape> $webhookRetriesPolicies A map of event types to retry policies. Each retry policy contains an array of `retries_ms` specifying the delays between retry attempts in milliseconds. Maximum 5 retries, total delay cannot exceed 60 seconds.
     * @param string $webhookURL use this field to override the URL for which Telnyx will send subsequent webhooks to for this call
     * @param WebhookURLMethod|value-of<WebhookURLMethod> $webhookURLMethod HTTP request type used for `webhook_url`
     * @param array<string,list<string>> $webhookURLs A map of event types to arrays of webhook URLs. When an event of the specified type occurs, the webhook URLs associated with that event type will be called instead of `webhook_url`. Events not mapped here will use the default `webhook_url`.
     * @param WebhookURLsMethod|value-of<WebhookURLsMethod> $webhookURLsMethod HTTP request method to invoke `webhook_urls`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function answer(
        string $callControlID,
        CallAssistantRequest|array|null $assistant = null,
        ?string $billingGroupID = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ConversationRelayEmbeddedConfig|array|null $conversationRelayConfig = null,
        ?array $customHeaders = null,
        DeepfakeDetection|array|null $deepfakeDetection = null,
        bool $enableReconnect = true,
        PreferredCodecs|string|null $preferredCodecs = null,
        Record|string|null $record = null,
        RecordChannels|string $recordChannels = 'dual',
        ?string $recordCustomFileName = null,
        RecordFormat|string $recordFormat = 'mp3',
        int $recordMaxLength = 0,
        ?array $recordRedaction = null,
        int $recordTimeoutSecs = 0,
        RecordTrack|string $recordTrack = 'both',
        RecordTrim|string|null $recordTrim = null,
        bool $sendSilenceWhenIdle = false,
        ?array $sipHeaders = null,
        SoundModifications|array|null $soundModifications = null,
        StreamBidirectionalCodec|string $streamBidirectionalCodec = 'PCMU',
        StreamBidirectionalMode|string $streamBidirectionalMode = 'mp3',
        StreamBidirectionalTargetLegs|string $streamBidirectionalTargetLegs = 'self',
        StreamCodec|string $streamCodec = 'default',
        StreamTrack|string $streamTrack = 'inbound_track',
        ?string $streamURL = null,
        bool $transcription = false,
        TranscriptionStartRequest|array|null $transcriptionConfig = null,
        ?array $webhookRetriesPolicies = null,
        ?string $webhookURL = null,
        WebhookURLMethod|string $webhookURLMethod = 'POST',
        ?array $webhookURLs = null,
        WebhookURLsMethod|string $webhookURLsMethod = 'POST',
        RequestOptions|array|null $requestOptions = null,
    ): ActionAnswerResponse {
        $params = array_filter(
            [
                'assistant' => $assistant ?? Omitted::VALUE,
                'billingGroupID' => $billingGroupID ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'conversationRelayConfig' => $conversationRelayConfig ?? Omitted::VALUE,
                'customHeaders' => $customHeaders ?? Omitted::VALUE,
                'deepfakeDetection' => $deepfakeDetection ?? Omitted::VALUE,
                'enableReconnect' => $enableReconnect,
                'preferredCodecs' => $preferredCodecs ?? Omitted::VALUE,
                'record' => $record ?? Omitted::VALUE,
                'recordChannels' => $recordChannels,
                'recordCustomFileName' => $recordCustomFileName ?? Omitted::VALUE,
                'recordFormat' => $recordFormat,
                'recordMaxLength' => $recordMaxLength,
                'recordRedaction' => $recordRedaction ?? Omitted::VALUE,
                'recordTimeoutSecs' => $recordTimeoutSecs,
                'recordTrack' => $recordTrack,
                'recordTrim' => $recordTrim ?? Omitted::VALUE,
                'sendSilenceWhenIdle' => $sendSilenceWhenIdle,
                'sipHeaders' => $sipHeaders ?? Omitted::VALUE,
                'soundModifications' => $soundModifications ?? Omitted::VALUE,
                'streamBidirectionalCodec' => $streamBidirectionalCodec,
                'streamBidirectionalMode' => $streamBidirectionalMode,
                'streamBidirectionalTargetLegs' => $streamBidirectionalTargetLegs,
                'streamCodec' => $streamCodec,
                'streamTrack' => $streamTrack,
                'streamURL' => $streamURL ?? Omitted::VALUE,
                'transcription' => $transcription,
                'transcriptionConfig' => $transcriptionConfig ?? Omitted::VALUE,
                'webhookRetriesPolicies' => $webhookRetriesPolicies ?? Omitted::VALUE,
                'webhookURL' => $webhookURL ?? Omitted::VALUE,
                'webhookURLMethod' => $webhookURLMethod,
                'webhookURLs' => $webhookURLs ?? Omitted::VALUE,
                'webhookURLsMethod' => $webhookURLsMethod,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->answer($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Bridge two call control calls.
     *
     * **Expected Webhooks:**
     *
     * - `call.bridged` for Leg A
     * - `call.bridged` for Leg B
     *
     * @param string $callControlIDToBridge Unique identifier and token for controlling the call
     * @param string $callControlIDToBridgeWith the Call Control ID of the call you want to bridge with, can't be used together with queue parameter or video_room_id parameter
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param bool $holdAfterUnbridge Specifies behavior after the bridge ends. If set to `true`, the current leg will be put on hold after unbridge instead of being hung up.
     * @param MuteDtmf|value-of<MuteDtmf> $muteDtmf When enabled, DTMF tones are not passed to the call participant. The webhooks containing the DTMF information will be sent.
     * @param ParkAfterUnbridge|value-of<ParkAfterUnbridge> $parkAfterUnbridge Specifies behavior after the bridge ends (i.e. the opposite leg either hangs up or is transferred). If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg.
     * @param bool $playRingtone specifies whether to play a ringtone if the call you want to bridge with has not yet been answered
     * @param bool $preventDoubleBridge When set to `true`, it prevents bridging if the target call is already bridged to another call. Disabled by default.
     * @param string $queue The name of the queue you want to bridge with, can't be used together with call_control_id parameter or video_room_id parameter. Bridging with a queue means bridging with the first call in the queue. The call will always be removed from the queue regardless of whether bridging succeeds. Returns an error when the queue is empty.
     * @param \Telnyx\Calls\Actions\ActionBridgeParams\Record|value-of<\Telnyx\Calls\Actions\ActionBridgeParams\Record> $record Start recording automatically after an event. Disabled by default.
     * @param \Telnyx\Calls\Actions\ActionBridgeParams\RecordChannels|value-of<\Telnyx\Calls\Actions\ActionBridgeParams\RecordChannels> $recordChannels defines which channel should be recorded ('single' or 'dual') when `record` is specified
     * @param string $recordCustomFileName The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     * @param \Telnyx\Calls\Actions\ActionBridgeParams\RecordFormat|value-of<\Telnyx\Calls\Actions\ActionBridgeParams\RecordFormat> $recordFormat defines the format of the recording ('wav' or 'mp3') when `record` is specified
     * @param int $recordMaxLength Defines the maximum length for the recording in seconds when `record` is specified. The minimum value is 0. The maximum value is 43200. The default value is 0 (infinite).
     * @param list<\Telnyx\Calls\Actions\ActionBridgeParams\RecordRedaction|value-of<\Telnyx\Calls\Actions\ActionBridgeParams\RecordRedaction>> $recordRedaction Applies to the recording started with `record`. Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     * @param int $recordTimeoutSecs The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected when `record` is specified. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     * @param \Telnyx\Calls\Actions\ActionBridgeParams\RecordTrack|value-of<\Telnyx\Calls\Actions\ActionBridgeParams\RecordTrack> $recordTrack The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     * @param \Telnyx\Calls\Actions\ActionBridgeParams\RecordTrim|value-of<\Telnyx\Calls\Actions\ActionBridgeParams\RecordTrim> $recordTrim when set to `trim-silence`, silence will be removed from the beginning and end of the recording
     * @param Ringtone|value-of<Ringtone> $ringtone Specifies which country ringtone to play when `play_ringtone` is set to `true`. If not set, the US ringtone will be played.
     * @param string $videoRoomContext The additional parameter that will be passed to the video conference. It is a text field and the user can decide how to use it. For example, you can set the participant name or pass JSON text. It can be used only with video_room_id parameter.
     * @param string $videoRoomID the ID of the video room you want to bridge with, can't be used together with call_control_id parameter or queue parameter
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function bridge(
        string $callControlIDToBridge,
        ?string $callControlIDToBridgeWith = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ?bool $holdAfterUnbridge = null,
        MuteDtmf|string $muteDtmf = 'none',
        ParkAfterUnbridge|string|null $parkAfterUnbridge = null,
        bool $playRingtone = false,
        bool $preventDoubleBridge = false,
        ?string $queue = null,
        \Telnyx\Calls\Actions\ActionBridgeParams\Record|string|null $record = null,
        \Telnyx\Calls\Actions\ActionBridgeParams\RecordChannels|string $recordChannels = 'dual',
        ?string $recordCustomFileName = null,
        \Telnyx\Calls\Actions\ActionBridgeParams\RecordFormat|string $recordFormat = 'mp3',
        int $recordMaxLength = 0,
        ?array $recordRedaction = null,
        int $recordTimeoutSecs = 0,
        \Telnyx\Calls\Actions\ActionBridgeParams\RecordTrack|string $recordTrack = 'both',
        \Telnyx\Calls\Actions\ActionBridgeParams\RecordTrim|string|null $recordTrim = null,
        Ringtone|string $ringtone = 'us',
        ?string $videoRoomContext = null,
        ?string $videoRoomID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionBridgeResponse {
        $params = array_filter(
            [
                'callControlIDToBridgeWith' => $callControlIDToBridgeWith ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'holdAfterUnbridge' => $holdAfterUnbridge ?? Omitted::VALUE,
                'muteDtmf' => $muteDtmf,
                'parkAfterUnbridge' => $parkAfterUnbridge ?? Omitted::VALUE,
                'playRingtone' => $playRingtone,
                'preventDoubleBridge' => $preventDoubleBridge,
                'queue' => $queue ?? Omitted::VALUE,
                'record' => $record ?? Omitted::VALUE,
                'recordChannels' => $recordChannels,
                'recordCustomFileName' => $recordCustomFileName ?? Omitted::VALUE,
                'recordFormat' => $recordFormat,
                'recordMaxLength' => $recordMaxLength,
                'recordRedaction' => $recordRedaction ?? Omitted::VALUE,
                'recordTimeoutSecs' => $recordTimeoutSecs,
                'recordTrack' => $recordTrack,
                'recordTrim' => $recordTrim ?? Omitted::VALUE,
                'ringtone' => $ringtone,
                'videoRoomContext' => $videoRoomContext ?? Omitted::VALUE,
                'videoRoomID' => $videoRoomID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->bridge($callControlIDToBridge, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Places the call into a queue, where it waits until it is removed or bridged to another leg. Queue behavior is configured through the request body.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $queueName The name of the queue the call should be put in. If a queue with a given name doesn't exist yet it will be created.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param bool $keepAfterHangup If set to true, the call will remain in the queue after hangup. In this case bridging to such call will fail with necessary information needed to re-establish the call.
     * @param int $maxSize The maximum number of calls allowed in the queue at a given time. Can't be modified for an existing queue.
     * @param int $maxWaitTimeSecs the number of seconds after which the call will be removed from the queue
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enqueue(
        string $callControlID,
        string $queueName,
        ?string $clientState = null,
        ?string $commandID = null,
        bool $keepAfterHangup = false,
        int $maxSize = 100,
        ?int $maxWaitTimeSecs = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionEnqueueResponse {
        $params = array_filter(
            [
                'queueName' => $queueName,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'keepAfterHangup' => $keepAfterHangup,
                'maxSize' => $maxSize,
                'maxWaitTimeSecs' => $maxWaitTimeSecs ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enqueue($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Gather DTMF signals to build interactive menus.
     *
     * You can pass a list of valid digits. The `Answer` command must be issued before the `gather` command.
     *
     * **Expected Webhooks:**
     *
     * - `call.dtmf.received` (you may receive many of these webhooks)
     * - `call.gather.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $gatherID An id that will be sent back in the corresponding `call.gather.ended` webhook. Will be randomly generated if not specified.
     * @param int $initialTimeoutMillis the number of milliseconds to wait for the first DTMF
     * @param int $interDigitTimeoutMillis the number of milliseconds to wait for input between digits
     * @param int $maximumDigits The maximum number of digits to fetch. This parameter has a maximum value of 128.
     * @param int $minimumDigits The minimum number of digits to fetch. This parameter has a minimum value of 1.
     * @param string $terminatingDigit The digit used to terminate input if fewer than `maximum_digits` digits have been gathered. Set to an empty string to disable the terminating digit entirely, so that a digit such as `#` can be collected as input per `valid_digits`.
     * @param int $timeoutMillis the number of milliseconds to wait to complete the request
     * @param string $validDigits a list of all digits accepted as valid
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function gather(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $gatherID = null,
        int $initialTimeoutMillis = 5000,
        int $interDigitTimeoutMillis = 5000,
        int $maximumDigits = 128,
        int $minimumDigits = 1,
        string $terminatingDigit = '#',
        int $timeoutMillis = 60000,
        string $validDigits = '0123456789#*',
        RequestOptions|array|null $requestOptions = null,
    ): ActionGatherResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'gatherID' => $gatherID ?? Omitted::VALUE,
                'initialTimeoutMillis' => $initialTimeoutMillis,
                'interDigitTimeoutMillis' => $interDigitTimeoutMillis,
                'maximumDigits' => $maximumDigits,
                'minimumDigits' => $minimumDigits,
                'terminatingDigit' => $terminatingDigit,
                'timeoutMillis' => $timeoutMillis,
                'validDigits' => $validDigits,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->gather($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Gather parameters defined in the request payload using a voice assistant.
     *
     *  You can pass parameters described as a JSON Schema object and the voice assistant will attempt to gather these informations.
     *
     * **Expected Webhooks:**
     *
     * - [`call.conversation.created`](/api-reference/callbacks/call-conversation-created) includes `conversation_id` during startup
     * - `call.ai_gather.ended`
     * - `call.conversation.ended`
     * - `call.ai_gather.partial_results` (if `send_partial_results` is set to `true`)
     * - `call.ai_gather.message_history_updated` (if `send_message_history_updates` is set to `true`)
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array<string,mixed> $parameters The parameters described as a JSON Schema object that needs to be gathered by the voice assistant. See the [JSON Schema reference](https://json-schema.org/understanding-json-schema) for documentation about the format
     * @param Assistant|AssistantShape $assistant assistant configuration including choice of LLM, custom instructions, and tools
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $gatherEndedSpeech Text that will be played when the gathering has finished. There is a 3,000 character limit.
     * @param string $greeting Text that will be played when the gathering starts, if none then nothing will be played when the gathering starts. The greeting can be text for any voice or SSML for `AWS.Polly.<voice_id>` voices. There is a 3,000 character limit.
     * @param InterruptionSettings|InterruptionSettingsShape $interruptionSettings Settings for handling user interruptions during assistant speech
     * @param GoogleTranscriptionLanguage|value-of<GoogleTranscriptionLanguage> $language Language to use for speech recognition
     * @param list<MessageHistory|MessageHistoryShape> $messageHistory the message history you want the voice assistant to be aware of, this can be useful to keep the context of the conversation, or to pass additional information to the voice assistant
     * @param string $pronunciationDictID the ID of a pronunciation dictionary to use for this gather
     * @param bool $sendMessageHistoryUpdates Default is `false`. If set to `true`, the voice assistant will send updates to the message history via the `call.ai_gather.message_history_updated` callback in real time as the message history is updated.
     * @param bool $sendPartialResults Default is `false`. If set to `true`, the voice assistant will send partial results via the `call.ai_gather.partial_results` callback in real time as individual fields are gathered. If set to `false`, the voice assistant will only send the final result via the `call.ai_gather.ended` callback.
     * @param int $timeoutMillis override the time to wait for the user response (in milliseconds)
     * @param TranscriptionConfig|TranscriptionConfigShape $transcription The settings associated with speech to text for the voice assistant. This is only relevant if the assistant uses a text-to-text language model. Any assistant using a model with native audio support (e.g. `fixie-ai/ultravox-v0_4`) will ignore this field.
     * @param int $userResponseTimeoutMs the maximum time in milliseconds to wait for user response before timing out
     * @param string $voice The voice to be used by the voice assistant. Currently we support ElevenLabs, Telnyx and AWS voices.
     *
     *  **Supported Providers:**
     * - **AWS:** Use `AWS.Polly.<VoiceId>` (e.g., `AWS.Polly.Joanna`). For neural voices, which provide more realistic, human-like speech, append `-Neural` to the `VoiceId` (e.g., `AWS.Polly.Joanna-Neural`). Check the [available voices](https://docs.aws.amazon.com/polly/latest/dg/available-voices.html) for compatibility.
     * - **Azure:** Use `Azure.<VoiceId>` (e.g., `Azure.en-CA-ClaraNeural`, `Azure.en-CA-LiamNeural`, `Azure.en-US-BrianMultilingualNeural`, `Azure.en-US-Ava:DragonHDLatestNeural`). For a complete list of voices, go to [Azure Voice Gallery](https://speech.microsoft.com/portal/voicegallery).
     * - **ElevenLabs:** Use `ElevenLabs.<ModelId>.<VoiceId>` (e.g., `ElevenLabs.BaseModel.John`). The `ModelId` part is optional. To use ElevenLabs, you must provide your ElevenLabs API key as an integration secret under `"voice_settings": {"api_key_ref": "<secret_id>"}`. See [integration secrets documentation](https://developers.telnyx.com/api/secrets-manager/integration-secrets/create-integration-secret) for details. Check [available voices](https://elevenlabs.io/docs/api-reference/get-voices).
     *  - **Telnyx:** Use `Telnyx.<model_id>.<voice_id>`
     * - **Inworld:** Use `Inworld.<ModelId>.<VoiceId>` (e.g., `Inworld.Mini.Loretta`, `Inworld.Max.Oliver`, `Inworld.TTS2.Loretta`). Supported models: `Mini`, `Max`, `TTS2`.
     * - **Fish Audio:** Use `FishAudio.<ModelId>.<VoiceId>` (e.g., `FishAudio.s2.1-pro.<reference_id>`). Supported models: `s3-pro`, `s2.1-pro`, `s2-pro`, `drama-3`. `VoiceId` is a Fish Voice-Library reference ID.
     * - **Soniox:** Use `Soniox.<ModelId>.<VoiceId>` (e.g., `Soniox.tts-rt-v2.Emma`). Supported model: `tts-rt-v2`. Browse the catalog via the [Voices API](https://developers.telnyx.com/api-reference/text-to-speech-commands/list-available-voices). Every voice speaks all supported languages; set `language` to the two-letter ISO 639-1 code of the text, for example `it`. SSML is not supported. Use `voice_settings` to configure `speed` (0.7 to 1.3) and `reduce_silence`.
     * - **xAI:** Use `xAI.<VoiceId>` (e.g., `xAI.eve`). Available voices: `eve`, `ara`, `rex`, `sal`, `leo`.
     * - **Humain:** Use `Humain.<VoiceId>` (e.g., `Humain.sara-ar`). Available voices: `sara-en`, `abdulaziz-en`, `sara-ar`, `abdulaziz-ar`, `nourah-ar`, `abdullah-ar`. Native Arabic (Saudi dialect) and English voices only — no `ModelId` segment.
     * @param VoiceSettingsShape $voiceSettings The settings associated with the voice selected
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function gatherUsingAI(
        string $callControlID,
        array $parameters,
        Assistant|array|null $assistant = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $gatherEndedSpeech = null,
        ?string $greeting = null,
        InterruptionSettings|array|null $interruptionSettings = null,
        GoogleTranscriptionLanguage|string $language = 'en',
        ?array $messageHistory = null,
        ?string $pronunciationDictID = null,
        ?bool $sendMessageHistoryUpdates = null,
        ?bool $sendPartialResults = null,
        ?int $timeoutMillis = null,
        TranscriptionConfig|array|null $transcription = null,
        int $userResponseTimeoutMs = 10000,
        string $voice = 'Telnyx.KokoroTTS.af',
        \Telnyx\Calls\Actions\ElevenLabsVoiceSettings|array|\Telnyx\Calls\Actions\TelnyxVoiceSettings|\Telnyx\Calls\Actions\AwsVoiceSettings|\Telnyx\AzureVoiceSettings|\Telnyx\ResembleVoiceSettings|XaiVoiceSettings2|\Telnyx\Calls\Actions\SonioxVoiceSettings|null $voiceSettings = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionGatherUsingAIResponse {
        $params = array_filter(
            [
                'parameters' => $parameters,
                'assistant' => $assistant ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'gatherEndedSpeech' => $gatherEndedSpeech ?? Omitted::VALUE,
                'greeting' => $greeting ?? Omitted::VALUE,
                'interruptionSettings' => $interruptionSettings ?? Omitted::VALUE,
                'language' => $language,
                'messageHistory' => $messageHistory ?? Omitted::VALUE,
                'pronunciationDictID' => $pronunciationDictID ?? Omitted::VALUE,
                'sendMessageHistoryUpdates' => $sendMessageHistoryUpdates ?? Omitted::VALUE,
                'sendPartialResults' => $sendPartialResults ?? Omitted::VALUE,
                'timeoutMillis' => $timeoutMillis ?? Omitted::VALUE,
                'transcription' => $transcription ?? Omitted::VALUE,
                'userResponseTimeoutMs' => $userResponseTimeoutMs,
                'voice' => $voice,
                'voiceSettings' => $voiceSettings ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->gatherUsingAI($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Play an audio file on the call until the required DTMF signals are gathered to build interactive menus.
     *
     * You can pass a list of valid digits along with an 'invalid_audio_url', which will be played back at the beginning of each prompt. Playback will be interrupted when a DTMF signal is received. The `Answer command must be issued before the `gather_using_audio` command.
     *
     * **Expected Webhooks:**
     *
     * - `call.playback.started`
     * - `call.playback.ended`
     * - `call.dtmf.received` (you may receive many of these webhooks)
     * - `call.gather.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $audioURL The URL of a file to be played back at the beginning of each prompt. The URL can point to either a WAV or MP3 file. media_name and audio_url cannot be used together in one request.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param int $interDigitTimeoutMillis the number of milliseconds to wait for input between digits
     * @param string $invalidAudioURL The URL of a file to play when digits don't match the `valid_digits` parameter or the number of digits is not between `min` and `max`. The URL can point to either a WAV or MP3 file. invalid_media_name and invalid_audio_url cannot be used together in one request.
     * @param string $invalidMediaName The media_name of a file to be played back when digits don't match the `valid_digits` parameter or the number of digits is not between `min` and `max`. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param int $maximumDigits The maximum number of digits to fetch. This parameter has a maximum value of 128.
     * @param int $maximumTries the maximum number of times the file should be played if there is no input from the user on the call
     * @param string $mediaName The media_name of a file to be played back at the beginning of each prompt. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param int $minimumDigits The minimum number of digits to fetch. This parameter has a minimum value of 1.
     * @param string $terminatingDigit The digit used to terminate input if fewer than `maximum_digits` digits have been gathered. Set to an empty string to disable the terminating digit entirely, so that a digit such as `#` can be collected as input per `valid_digits`.
     * @param int $timeoutMillis the number of milliseconds to wait for a DTMF response after file playback ends before a replaying the sound file
     * @param string $validDigits a list of all digits accepted as valid
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function gatherUsingAudio(
        string $callControlID,
        ?string $audioURL = null,
        ?string $clientState = null,
        ?string $commandID = null,
        int $interDigitTimeoutMillis = 5000,
        ?string $invalidAudioURL = null,
        ?string $invalidMediaName = null,
        int $maximumDigits = 128,
        int $maximumTries = 3,
        ?string $mediaName = null,
        int $minimumDigits = 1,
        string $terminatingDigit = '#',
        int $timeoutMillis = 60000,
        string $validDigits = '0123456789#*',
        RequestOptions|array|null $requestOptions = null,
    ): ActionGatherUsingAudioResponse {
        $params = array_filter(
            [
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'interDigitTimeoutMillis' => $interDigitTimeoutMillis,
                'invalidAudioURL' => $invalidAudioURL ?? Omitted::VALUE,
                'invalidMediaName' => $invalidMediaName ?? Omitted::VALUE,
                'maximumDigits' => $maximumDigits,
                'maximumTries' => $maximumTries,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'minimumDigits' => $minimumDigits,
                'terminatingDigit' => $terminatingDigit,
                'timeoutMillis' => $timeoutMillis,
                'validDigits' => $validDigits,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->gatherUsingAudio($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Convert text to speech and play it on the call until the required DTMF signals are gathered to build interactive menus.
     *
     * You can pass a list of valid digits along with an 'invalid_payload', which will be played back at the beginning of each prompt. Speech will be interrupted when a DTMF signal is received. The `Answer` command must be issued before the `gather_using_speak` command.
     *
     * **Expected Webhooks:**
     *
     * - `call.dtmf.received` (you may receive many of these webhooks)
     * - `call.gather.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $payload The text or SSML to be converted into speech. There is a 3,000 character limit.
     * @param string $voice Specifies the voice used in speech synthesis.
     *
     * - Define voices using the format `<Provider>.<Model>.<VoiceId>`. Specifying only the provider will give default values for voice_id and model_id.
     *
     *  **Supported Providers:**
     * - **AWS:** Use `AWS.Polly.<VoiceId>` (e.g., `AWS.Polly.Joanna`). For neural voices, which provide more realistic, human-like speech, append `-Neural` to the `VoiceId` (e.g., `AWS.Polly.Joanna-Neural`). Check the [available voices](https://docs.aws.amazon.com/polly/latest/dg/available-voices.html) for compatibility.
     * - **Azure:** Use `Azure.<VoiceId>` (e.g., `Azure.en-CA-ClaraNeural`, `Azure.en-US-BrianMultilingualNeural`, `Azure.en-US-Ava:DragonHDLatestNeural`). For a complete list of voices, go to [Azure Voice Gallery](https://speech.microsoft.com/portal/voicegallery). Use `voice_settings` to configure custom deployments, regions, or API keys.
     * - **ElevenLabs:** Use `ElevenLabs.<ModelId>.<VoiceId>` (e.g., `ElevenLabs.eleven_multilingual_v2.21m00Tcm4TlvDq8ikWAM`). The `ModelId` part is optional. To use ElevenLabs, you must provide your ElevenLabs API key as an integration identifier secret in `"voice_settings": {"api_key_ref": "<secret_identifier>"}`. See [integration secrets documentation](https://developers.telnyx.com/api/secrets-manager/integration-secrets/create-integration-secret) for details. Check [available voices](https://elevenlabs.io/docs/api-reference/get-voices).
     * - **Telnyx:** Use `Telnyx.<model_id>.<voice_id>` (e.g., `Telnyx.KokoroTTS.af`). Use `voice_settings` to configure voice_speed and other synthesis parameters. `Bayan` provides Arabic (multiple dialects) and English voices (e.g., `Telnyx.Bayan.Ahmed`, `Telnyx.Bayan.Amanda`). `Sukhan` provides Urdu voices (e.g., `Telnyx.Sukhan.urdu-professor`); `voice_speed` is not supported.
     * - **Minimax:** Use `Minimax.<ModelId>.<VoiceId>` (e.g., `Minimax.speech-02-hd.Wise_Woman`). Supported models: `speech-02-turbo`, `speech-02-hd`, `speech-2.6-turbo`, `speech-2.8-turbo`. Use `voice_settings` to configure speed, volume, pitch, and language_boost.
     * - **Resemble:** Use `Resemble.<ModelId>.<VoiceId>` (e.g., `Resemble.Turbo.Aaron_en-US`). Supported models: `Pro`, `Turbo`, `Urdu`. `<VoiceId>` is a stock voice name or the ID of a Resemble voice clone. Use `voice_settings` to configure precision, sample_rate, and format.
     * - **Inworld:** Use `Inworld.<ModelId>.<VoiceId>` (e.g., `Inworld.Mini.Loretta`, `Inworld.Max.Oliver`, `Inworld.TTS2.Loretta`). Supported models: `Mini`, `Max`, `TTS2`. Use `voice_settings` to configure `delivery_mode` (`STABLE`, `BALANCED`, `CREATIVE`), supported by `TTS2` only.
     * - **Fish Audio:** Use `FishAudio.<ModelId>.<VoiceId>` (e.g., `FishAudio.s2.1-pro.<reference_id>`). Supported models: `s3-pro`, `s2.1-pro`, `s2-pro`, `drama-3`. `VoiceId` is a Fish Voice-Library reference ID.
     * - **Soniox:** Use `Soniox.<ModelId>.<VoiceId>` (e.g., `Soniox.tts-rt-v2.Emma`). Supported model: `tts-rt-v2`. Browse the catalog via the [Voices API](https://developers.telnyx.com/api-reference/text-to-speech-commands/list-available-voices). Every voice speaks all supported languages; set `language` to the two-letter ISO 639-1 code of the text, for example `it`. SSML is not supported. Use `voice_settings` to configure `speed` (0.7 to 1.3) and `reduce_silence`.
     * - **xAI:** Use `xAI.<VoiceId>` (e.g., `xAI.eve`). Available voices: `eve`, `ara`, `rex`, `sal`, `leo`.
     * - **Humain:** Use `Humain.<VoiceId>` (e.g., `Humain.sara-ar`). Available voices: `sara-en`, `abdulaziz-en`, `sara-ar`, `abdulaziz-ar`, `nourah-ar`, `abdullah-ar`. Native Arabic (Saudi dialect) and English voices only — no `ModelId` segment.
     *
     * For service_level basic, you may define the gender of the speaker (male or female).
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param int $interDigitTimeoutMillis the number of milliseconds to wait for input between digits
     * @param string $invalidPayload The text or SSML to be converted into speech when digits don't match the `valid_digits` parameter or the number of digits is not between `min` and `max`. There is a 3,000 character limit.
     * @param Language|value-of<Language> $language The language you want spoken. This parameter is ignored when a `Polly.*` voice is specified.
     * @param int $maximumDigits The maximum number of digits to fetch. This parameter has a maximum value of 128.
     * @param int $maximumTries the maximum number of times that a file should be played back if there is no input from the user on the call
     * @param int $minimumDigits The minimum number of digits to fetch. This parameter has a minimum value of 1.
     * @param PayloadType|value-of<PayloadType> $payloadType The type of the provided payload. The payload can either be plain text, or Speech Synthesis Markup Language (SSML).
     * @param ServiceLevel|value-of<ServiceLevel> $serviceLevel This parameter impacts speech quality, language options and payload types. When using `basic`, only the `en-US` language and payload type `text` are allowed.
     * @param string $terminatingDigit The digit used to terminate input if fewer than `maximum_digits` digits have been gathered. Set to an empty string to disable the terminating digit entirely, so that a digit such as `#` can be collected as input per `valid_digits`.
     * @param int $timeoutMillis the number of milliseconds to wait for a DTMF response after speak ends before a replaying the sound file
     * @param string $validDigits a list of all digits accepted as valid
     * @param VoiceSettingsShape1 $voiceSettings The settings associated with the voice selected
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function gatherUsingSpeak(
        string $callControlID,
        string $payload,
        string $voice,
        ?string $clientState = null,
        ?string $commandID = null,
        int $interDigitTimeoutMillis = 5000,
        ?string $invalidPayload = null,
        Language|string|null $language = null,
        int $maximumDigits = 128,
        int $maximumTries = 3,
        int $minimumDigits = 1,
        PayloadType|string $payloadType = 'text',
        ServiceLevel|string $serviceLevel = 'premium',
        string $terminatingDigit = '#',
        int $timeoutMillis = 60000,
        string $validDigits = '0123456789#*',
        \Telnyx\Calls\Actions\ElevenLabsVoiceSettings|array|\Telnyx\Calls\Actions\TelnyxVoiceSettings|\Telnyx\Calls\Actions\AwsVoiceSettings|\Telnyx\MinimaxVoiceSettings|\Telnyx\AzureVoiceSettings|\Telnyx\ResembleVoiceSettings|\Telnyx\InworldVoiceSettings|XaiVoiceSettings2|\Telnyx\Calls\Actions\SonioxVoiceSettings|null $voiceSettings = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionGatherUsingSpeakResponse {
        $params = array_filter(
            [
                'payload' => $payload,
                'voice' => $voice,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'interDigitTimeoutMillis' => $interDigitTimeoutMillis,
                'invalidPayload' => $invalidPayload ?? Omitted::VALUE,
                'language' => $language ?? Omitted::VALUE,
                'maximumDigits' => $maximumDigits,
                'maximumTries' => $maximumTries,
                'minimumDigits' => $minimumDigits,
                'payloadType' => $payloadType,
                'serviceLevel' => $serviceLevel,
                'terminatingDigit' => $terminatingDigit,
                'timeoutMillis' => $timeoutMillis,
                'validDigits' => $validDigits,
                'voiceSettings' => $voiceSettings ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->gatherUsingSpeak($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Hang up the call.
     *
     * **Expected Webhooks:**
     *
     * - `call.hangup`
     * - `call.recording.saved`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param list<CustomSipHeader|CustomSipHeaderShape> $customHeaders custom headers to be added to the SIP BYE message
     * @param string $reason Text for the SIP `Reason` header (RFC 3326) sent when cancelling an unanswered outbound leg. The SIP CANCEL carries `Reason: SIP;cause=200;text="<reason>"`; phones such as Poly and Yealink use it to suppress the missed-call entry for a call answered elsewhere. Has no effect on an answered leg or an inbound leg. A hangup sent before the leg's `call.initiated` webhook still hangs up the leg, but without the `Reason` header. Must not contain `"`, `\`, control characters, or characters outside the Basic Multilingual Plane (such as emoji); invalid values are rejected with a 422.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function hangup(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?array $customHeaders = null,
        ?string $reason = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionHangupResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'customHeaders' => $customHeaders ?? Omitted::VALUE,
                'reason' => $reason ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->hangup($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Add a participant to an existing AI assistant conversation. Use this command to bring an additional call leg into a running AI conversation.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $conversationID the ID of the AI assistant conversation to join
     * @param AIAssistantJoinParticipant|AIAssistantJoinParticipantShape $participant
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function joinAIAssistant(
        string $callControlID,
        string $conversationID,
        AIAssistantJoinParticipant|array $participant,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionJoinAIAssistantResponse {
        $params = array_filter(
            [
                'conversationID' => $conversationID,
                'participant' => $participant,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->joinAIAssistant($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes the call from the queue it is currently waiting in. The call remains active and can be directed with further call commands.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function leaveQueue(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionLeaveQueueResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->leaveQueue($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Pause recording the call. Recording can be resumed via Resume recording command.
     *
     * **Expected Webhooks:**
     *
     * There are no webhooks associated with this command.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $recordingID uniquely identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function pauseRecording(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $recordingID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionPauseRecordingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'recordingID' => $recordingID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->pauseRecording($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Collect payment details from the caller using DTMF and either charge or tokenize the payment method through a configured Pay connector. Pay pauses active call recordings while sensitive payment details are collected.
     *
     * When `payment_token` is supplied, the DTMF collection steps are skipped and the existing token is sent to the connector.
     *
     * **Expected Webhooks:**
     *
     * - `call.payment.progress`
     * - `call.payment.completed`
     * - `call.speak.failed` (only when a prompt cannot be played)
     *
     * **Test mode card numbers:** `4111111111111111` (Visa), `5555555555554444` (Mastercard), `378282246310005` (American Express), `6011111111111117` (Discover), `3065930009020004` (Diners Club), `3566002020360505` (JCB), `6200000000000005` (UnionPay), and `6771798021000008` (Maestro). Test-mode connectors reject other card numbers before contacting the configured processor. The UnionPay and Maestro numbers are accepted for processor testing, but Pay currently does not emit a card type for them.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param float $amount Amount to charge. Required when `transaction_type` is `charge`.
     * @param string $clientState base64-encoded state included in subsequent webhooks
     * @param string $commandID Idempotency key for the command. Telnyx ignores a duplicate command with the same `command_id` for the same `call_control_id`.
     * @param string $connectorName name of the Pay connector used to process the transaction
     * @param string $currency ISO 4217 alphabetic currency code for the transaction, in upper or lower case. Pay accepts every code in ISO 4217 List One, including fund codes, except codes without a minor unit (precious metals, SDR, bond-market units, `XTS`, and `XXX`). Pay does not check whether the payment processor supports the currency; the processor rejects unsupported currencies.
     * @param string $description optional description forwarded with the payment transaction
     * @param int $interDigitTimeoutMillis time in milliseconds to wait between consecutive DTMF digits
     * @param string $language language used for payment prompts
     * @param int $maxAttempts maximum number of attempts for each payment collection step
     * @param array<string,mixed> $metadata metadata forwarded to the Pay connector
     * @param int $minPostalCodeLength Minimum number of digits the caller must enter when collecting a credit-card billing postal code. Applies only when `postal_code` is `true` or `"true"` and no `payment_token` is supplied. The default is 1. The maximum number of digits collected is the greater of 10 and this value. This does not validate the length of a postal code supplied directly in `postal_code`.
     * @param array<string,mixed> $parameters additional parameters forwarded to the Pay connector
     * @param PaymentMethod|value-of<PaymentMethod> $paymentMethod payment method to collect
     * @param string $paymentToken Existing payment token. When supplied, payment-detail collection is skipped.
     * @param PostalCodeShape $postalCode Controls billing postal code collection for credit-card payments when no `payment_token` is supplied. Set to `true` or the string `"true"` (the default) to prompt the caller for a postal code. Set to `false` or the string `"false"` to skip the postal code prompt without supplying a postal code to the payment connector. Supply any other non-empty string, such as `"90210"`, to use that postal code without prompting. Empty or whitespace-only strings are rejected. This option does not affect ACH debit payments or payments using an existing token.
     * @param Prompts|PromptsShape $prompts custom text-to-speech prompts keyed by payment collection step
     * @param string $serviceLevel Speech synthesis service level used for payment prompts. Pay defaults to `premium`.
     * @param int $timeoutMillis time in milliseconds to wait for DTMF input for each collection step
     * @param TransactionType|value-of<TransactionType> $transactionType Transaction to perform. If omitted, Pay infers `tokenize` when `amount` is absent or zero and `charge` when `amount` is positive.
     * @param list<ValidCardType|value-of<ValidCardType>> $validCardTypes Restricts accepted card numbers to the listed card types. When the caller enters a card number that does not match one of the listed types, Pay treats the input as invalid and re-prompts for the card number. Cannot be used together with `payment_token`.
     * @param string $voice Voice used for payment prompts. Accepts `male`, `female`, or a provider voice in `<Provider>.<Model>.<VoiceId>` format, for example `AWS.Polly.Joanna`, `Telnyx.KokoroTTS.af`, or `ElevenLabs.eleven_flash_v2_5.<voice_id>`. ElevenLabs voices, including cloned and library voices referenced by their ElevenLabs voice ID, require `voice_settings.api_key_ref`. The voice is used for every prompt in the Pay session, including custom `prompts`. Community TTS voices are not supported for Pay prompts.
     * @param VoiceSettings|VoiceSettingsShape2 $voiceSettings Provider credentials for the prompt `voice`. Pay uses only `api_key_ref` and ignores every other key. Required for ElevenLabs voices.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function pay(
        string $callControlID,
        ?float $amount = null,
        ?string $clientState = null,
        ?string $commandID = null,
        string $connectorName = 'Default',
        string $currency = 'USD',
        ?string $description = null,
        int $interDigitTimeoutMillis = 5000,
        string $language = 'en-US',
        int $maxAttempts = 3,
        ?array $metadata = null,
        int $minPostalCodeLength = 1,
        ?array $parameters = null,
        PaymentMethod|string $paymentMethod = 'credit-card',
        ?string $paymentToken = null,
        string|bool $postalCode = 'true',
        Prompts|array|null $prompts = null,
        string $serviceLevel = 'premium',
        int $timeoutMillis = 5000,
        TransactionType|string|null $transactionType = null,
        ?array $validCardTypes = null,
        string $voice = 'female',
        VoiceSettings|array|null $voiceSettings = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionPayResponse {
        $params = array_filter(
            [
                'amount' => $amount ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'connectorName' => $connectorName,
                'currency' => $currency,
                'description' => $description ?? Omitted::VALUE,
                'interDigitTimeoutMillis' => $interDigitTimeoutMillis,
                'language' => $language,
                'maxAttempts' => $maxAttempts,
                'metadata' => $metadata ?? Omitted::VALUE,
                'minPostalCodeLength' => $minPostalCodeLength,
                'parameters' => $parameters ?? Omitted::VALUE,
                'paymentMethod' => $paymentMethod,
                'paymentToken' => $paymentToken ?? Omitted::VALUE,
                'postalCode' => $postalCode,
                'prompts' => $prompts ?? Omitted::VALUE,
                'serviceLevel' => $serviceLevel,
                'timeoutMillis' => $timeoutMillis,
                'transactionType' => $transactionType ?? Omitted::VALUE,
                'validCardTypes' => $validCardTypes ?? Omitted::VALUE,
                'voice' => $voice,
                'voiceSettings' => $voiceSettings ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->pay($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Initiate a SIP Refer on a Call Control call. You can initiate a SIP Refer at any point in the duration of a call.
     *
     * **Expected Webhooks:**
     *
     * - `call.refer.started`
     * - `call.refer.completed`
     * - `call.refer.failed`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $sipAddress the SIP URI to which the call will be referred to
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid execution of duplicate commands. Telnyx will ignore subsequent commands with the same `command_id` as one that has already been executed.
     * @param list<CustomSipHeader|CustomSipHeaderShape> $customHeaders custom headers to be added to the SIP INVITE
     * @param string $sipAuthPassword SIP Authentication password used for SIP challenges
     * @param string $sipAuthUsername SIP Authentication username used for SIP challenges
     * @param list<SipHeader|SipHeaderShape> $sipHeaders SIP headers to be added to the request. Currently only User-to-User header is supported.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function refer(
        string $callControlID,
        string $sipAddress,
        ?string $clientState = null,
        ?string $commandID = null,
        ?array $customHeaders = null,
        ?string $sipAuthPassword = null,
        ?string $sipAuthUsername = null,
        ?array $sipHeaders = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionReferResponse {
        $params = array_filter(
            [
                'sipAddress' => $sipAddress,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'customHeaders' => $customHeaders ?? Omitted::VALUE,
                'sipAuthPassword' => $sipAuthPassword ?? Omitted::VALUE,
                'sipAuthUsername' => $sipAuthUsername ?? Omitted::VALUE,
                'sipHeaders' => $sipHeaders ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->refer($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Reject an incoming call.
     *
     * **Expected Webhooks:**
     *
     * - `call.hangup`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param Cause|value-of<Cause> $cause Cause for call rejection. The cause sets the SIP response the caller receives: `USER_BUSY` sends 486 User Busy, `CALL_REJECTED` sends 603 Decline, `NOT_FOUND` sends 404 Not Found, and `TEMPORARILY_UNAVAILABLE` sends 480 Temporarily Unavailable.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function reject(
        string $callControlID,
        Cause|string $cause,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionRejectResponse {
        $params = array_filter(
            [
                'cause' => $cause,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->reject($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Resume recording the call.
     *
     * **Expected Webhooks:**
     *
     * There are no webhooks associated with this command.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $recordingID uniquely identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function resumeRecording(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $recordingID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionResumeRecordingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'recordingID' => $recordingID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->resumeRecording($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Sends DTMF tones from this leg. DTMF tones will be heard by the other end of the call.
     *
     * **Expected Webhooks:**
     *
     * There are no webhooks associated with this command.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $digits DTMF digits to send. Valid digits are 0-9, A-D, *, and #. Pauses can be added using w (0.5s) and W (1s).
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param int $durationMillis Specifies for how many milliseconds each digit will be played in the audio stream. Ranges from 100 to 500ms
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function sendDtmf(
        string $callControlID,
        string $digits,
        ?string $clientState = null,
        ?string $commandID = null,
        int $durationMillis = 250,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSendDtmfResponse {
        $params = array_filter(
            [
                'digits' => $digits,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'durationMillis' => $durationMillis,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->sendDtmf($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Sends SIP info from this leg.
     *
     * **Expected Webhooks:**
     *
     * - `call.sip_info.received` (to be received on the target call leg)
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $body Content of the SIP INFO
     * @param string $contentType Content type of the INFO body. Must be MIME type compliant. There is a 1,400 bytes limit
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function sendSipInfo(
        string $callControlID,
        string $body,
        string $contentType,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSendSipInfoResponse {
        $params = array_filter(
            [
                'body' => $body,
                'contentType' => $contentType,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->sendSipInfo($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Convert text to speech and play it back on the call. If multiple speak text commands are issued consecutively, the audio files will be placed in a queue awaiting playback.
     *
     * **Expected Webhooks:**
     *
     * - `call.speak.started`
     * - `call.speak.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $payload The text or SSML to be converted into speech. There is a 3,000 character limit.
     * @param string $voice Specifies the voice used in speech synthesis.
     *
     * - Define voices using the format `<Provider>.<Model>.<VoiceId>`. Specifying only the provider will give default values for voice_id and model_id.
     *
     *  **Supported Providers:**
     * - **AWS:** Use `AWS.Polly.<VoiceId>` (e.g., `AWS.Polly.Joanna`). For neural voices, which provide more realistic, human-like speech, append `-Neural` to the `VoiceId` (e.g., `AWS.Polly.Joanna-Neural`). Check the [available voices](https://docs.aws.amazon.com/polly/latest/dg/available-voices.html) for compatibility.
     * - **Azure:** Use `Azure.<VoiceId>` (e.g., `Azure.en-CA-ClaraNeural`, `Azure.en-US-BrianMultilingualNeural`, `Azure.en-US-Ava:DragonHDLatestNeural`). For a complete list of voices, go to [Azure Voice Gallery](https://speech.microsoft.com/portal/voicegallery). Use `voice_settings` to configure custom deployments, regions, or API keys.
     * - **ElevenLabs:** Use `ElevenLabs.<ModelId>.<VoiceId>` (e.g., `ElevenLabs.eleven_multilingual_v2.21m00Tcm4TlvDq8ikWAM`). The `ModelId` part is optional. To use ElevenLabs, you must provide your ElevenLabs API key as an integration identifier secret in `"voice_settings": {"api_key_ref": "<secret_identifier>"}`. See [integration secrets documentation](https://developers.telnyx.com/api/secrets-manager/integration-secrets/create-integration-secret) for details. Check [available voices](https://elevenlabs.io/docs/api-reference/get-voices).
     * - **Telnyx:** Use `Telnyx.<model_id>.<voice_id>` (e.g., `Telnyx.KokoroTTS.af`). Use `voice_settings` to configure voice_speed and other synthesis parameters. `Bayan` provides Arabic (multiple dialects) and English voices (e.g., `Telnyx.Bayan.Ahmed`, `Telnyx.Bayan.Amanda`). `Sukhan` provides Urdu voices (e.g., `Telnyx.Sukhan.urdu-professor`); `voice_speed` is not supported.
     * - **Minimax:** Use `Minimax.<ModelId>.<VoiceId>` (e.g., `Minimax.speech-02-hd.Wise_Woman`). Supported models: `speech-02-turbo`, `speech-02-hd`, `speech-2.6-turbo`, `speech-2.8-turbo`. Use `voice_settings` to configure speed, volume, pitch, and language_boost.
     * - **Resemble:** Use `Resemble.<ModelId>.<VoiceId>` (e.g., `Resemble.Turbo.Aaron_en-US`). Supported models: `Pro`, `Turbo`, `Urdu`. `<VoiceId>` is a stock voice name or the ID of a Resemble voice clone. Use `voice_settings` to configure precision, sample_rate, and format.
     * - **Inworld:** Use `Inworld.<ModelId>.<VoiceId>` (e.g., `Inworld.Mini.Loretta`, `Inworld.Max.Oliver`, `Inworld.TTS2.Loretta`). Supported models: `Mini`, `Max`, `TTS2`. Use `voice_settings` to configure `delivery_mode` (`STABLE`, `BALANCED`, `CREATIVE`), supported by `TTS2` only.
     * - **Fish Audio:** Use `FishAudio.<ModelId>.<VoiceId>` (e.g., `FishAudio.s2.1-pro.<reference_id>`). Supported models: `s3-pro`, `s2.1-pro`, `s2-pro`, `drama-3`. `VoiceId` is a Fish Voice-Library reference ID.
     * - **Soniox:** Use `Soniox.<ModelId>.<VoiceId>` (e.g., `Soniox.tts-rt-v2.Emma`). Supported model: `tts-rt-v2`. Browse the catalog via the [Voices API](https://developers.telnyx.com/api-reference/text-to-speech-commands/list-available-voices). Every voice speaks all supported languages; set `language` to the two-letter ISO 639-1 code of the text, for example `it`. SSML is not supported. Use `voice_settings` to configure `speed` (0.7 to 1.3) and `reduce_silence`.
     * - **xAI:** Use `xAI.<VoiceId>` (e.g., `xAI.eve`). Available voices: `eve`, `ara`, `rex`, `sal`, `leo`.
     * - **Humain:** Use `Humain.<VoiceId>` (e.g., `Humain.sara-ar`). Available voices: `sara-en`, `abdulaziz-en`, `sara-ar`, `abdulaziz-ar`, `nourah-ar`, `abdullah-ar`. Native Arabic (Saudi dialect) and English voices only — no `ModelId` segment.
     *
     * For service_level basic, you may define the gender of the speaker (male or female).
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param \Telnyx\Calls\Actions\ActionSpeakParams\Language|value-of<\Telnyx\Calls\Actions\ActionSpeakParams\Language> $language The language you want spoken. This parameter is ignored when a `Polly.*` voice is specified.
     * @param LoopcountShape $loop The number of times to play the audio file. Use `infinity` to loop indefinitely. Defaults to 1.
     * @param \Telnyx\Calls\Actions\ActionSpeakParams\PayloadType|value-of<\Telnyx\Calls\Actions\ActionSpeakParams\PayloadType> $payloadType The type of the provided payload. The payload can either be plain text, or Speech Synthesis Markup Language (SSML).
     * @param \Telnyx\Calls\Actions\ActionSpeakParams\ServiceLevel|value-of<\Telnyx\Calls\Actions\ActionSpeakParams\ServiceLevel> $serviceLevel This parameter impacts speech quality, language options and payload types. When using `basic`, only the `en-US` language and payload type `text` are allowed.
     * @param string $stop When specified, it stops the current audio being played. Specify `current` to stop the current audio being played, and to play the next file in the queue. Specify `all` to stop the current audio file being played and to also clear all audio files from the queue.
     * @param TargetLegs|value-of<TargetLegs> $targetLegs specifies which legs of the call should receive the spoken audio
     * @param VoiceSettingsShape3 $voiceSettings The settings associated with the voice selected
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function speak(
        string $callControlID,
        string $payload,
        string $voice,
        ?string $clientState = null,
        ?string $commandID = null,
        \Telnyx\Calls\Actions\ActionSpeakParams\Language|string|null $language = null,
        string|int|null $loop = null,
        \Telnyx\Calls\Actions\ActionSpeakParams\PayloadType|string $payloadType = 'text',
        \Telnyx\Calls\Actions\ActionSpeakParams\ServiceLevel|string $serviceLevel = 'premium',
        ?string $stop = null,
        TargetLegs|string $targetLegs = 'self',
        \Telnyx\Calls\Actions\ElevenLabsVoiceSettings|array|\Telnyx\Calls\Actions\TelnyxVoiceSettings|\Telnyx\Calls\Actions\AwsVoiceSettings|\Telnyx\MinimaxVoiceSettings|\Telnyx\AzureVoiceSettings|\Telnyx\ResembleVoiceSettings|\Telnyx\InworldVoiceSettings|XaiVoiceSettings2|\Telnyx\Calls\Actions\SonioxVoiceSettings|null $voiceSettings = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSpeakResponse {
        $params = array_filter(
            [
                'payload' => $payload,
                'voice' => $voice,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'language' => $language ?? Omitted::VALUE,
                'loop' => $loop ?? Omitted::VALUE,
                'payloadType' => $payloadType,
                'serviceLevel' => $serviceLevel,
                'stop' => $stop ?? Omitted::VALUE,
                'targetLegs' => $targetLegs,
                'voiceSettings' => $voiceSettings ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->speak($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start an AI assistant on the call.
     *
     * **Expected Webhooks:**
     *
     * - [`call.conversation.created`](/api-reference/callbacks/call-conversation-created) includes `conversation_id` during startup
     * - `call.conversation.ended`
     * - `call.conversation_insights.generated`
     * - [`call.conversation.messages_added`](/api-reference/callbacks/call-conversation-messages-added) (if the assistant has `telephony_settings.send_conversation_message_events` enabled)
     * - `call.ai_gather.message_history_updated` (if `send_message_history_updates` is set to `true`, or the assistant has `telephony_settings.send_message_history_updates` enabled)
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param CallAssistantRequest|CallAssistantRequestShape $assistant AI Assistant configuration and per-call overrides. All fields except `id` are optional. Omitted assistant fields use the stored configuration. Supplied `voice_settings` and `transcription` objects replace their stored objects rather than merging individual settings; include every setting you want to retain. `dynamic_variables` are merged, with request values taking precedence.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $greeting Text that will be played when the assistant starts, if none then nothing will be played when the assistant starts. The greeting can be text for any voice or SSML for `AWS.Polly.<voice_id>` voices. There is a 3,000 character limit.
     * @param InterruptionSettings|InterruptionSettingsShape $interruptionSettings Settings for handling user interruptions during assistant speech
     * @param list<MessageHistoryShape1> $messageHistory A list of messages to seed the conversation history before the assistant starts. Follows the same message format as the `ai_assistant_add_messages` command.
     * @param list<AIAssistantJoinParticipant|AIAssistantJoinParticipantShape> $participants a list of participants to add to the conversation when it starts
     * @param bool $sendMessageHistoryUpdates When `true`, a `call.ai_gather.message_history_updated` webhook carrying the full message history is sent each time the conversation message history is updated. The assistant's own `telephony_settings.send_message_history_updates` overrides this value when it is set.
     * @param TranscriptionConfig|TranscriptionConfigShape $transcription The settings associated with speech to text for the voice assistant. This is only relevant if the assistant uses a text-to-text language model. Any assistant using a model with native audio support (e.g. `fixie-ai/ultravox-v0_4`) will ignore this field.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startAIAssistant(
        string $callControlID,
        CallAssistantRequest|array|null $assistant = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $greeting = null,
        InterruptionSettings|array|null $interruptionSettings = null,
        array $messageHistory = [],
        array $participants = [],
        bool $sendMessageHistoryUpdates = false,
        TranscriptionConfig|array|null $transcription = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartAIAssistantResponse {
        $params = array_filter(
            [
                'assistant' => $assistant ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'greeting' => $greeting ?? Omitted::VALUE,
                'interruptionSettings' => $interruptionSettings ?? Omitted::VALUE,
                'messageHistory' => $messageHistory,
                'participants' => $participants,
                'sendMessageHistoryUpdates' => $sendMessageHistoryUpdates,
                'transcription' => $transcription ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startAIAssistant($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start a Conversation Relay session on an active call. Conversation Relay connects the call audio to your WebSocket so your application can exchange realtime messages with the caller while Telnyx handles speech recognition and text-to-speech. Only one AI Assistant or Conversation Relay session can be active on a call at a time.
     *
     * **Expected Webhooks:**
     *
     * - `call.conversation.ended` - Sent when the Conversation Relay session ends. If the customer WebSocket disconnects, the webhook payload `reason` is `customer_disconnect`.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param \Telnyx\Calls\Actions\ActionStartConversationRelayParams\Assistant|AssistantShape1 $assistant Custom parameters for the Conversation Relay session. Pass key-value data as `assistant.dynamic_variables` to make it available to the relay session.
     * @param string $clientState Use this field to add state to subsequent webhooks. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param bool $conversationRelayDtmfDetection enable DTMF detection for the relay session
     * @param ConversationRelaySettings|ConversationRelaySettingsShape $conversationRelaySettings Conversation Relay connection settings. This object can provide `url`, `dtmf_detection`, `interruptible`, `interruptible_greeting`, and `languages`. Top-level aliases override nested values when both are present.
     * @param string $conversationRelayURL WebSocket URL for your Conversation Relay server. Must start with `ws://` or `wss://`.
     * @param array<string,mixed> $customParameters Custom key-value parameters forwarded to the relay session as `assistant.dynamic_variables`. If `assistant.dynamic_variables` is also present, these values are merged in.
     * @param bool $dtmfDetection Public alias for `conversation_relay_dtmf_detection`. If both are present, this value wins.
     * @param list<string> $events An opt-in array of outbound WebSocket message streams to subscribe to. Recognized values are `speaker-events` (sends `agentSpeaking` and `clientSpeaking` messages) and `tokens-played` (sends `tokensPlayed` messages carrying the text just played over text-to-speech). When omitted, none of these messages are sent. Unrecognized values are accepted and ignored. (The TeXML `<ConversationRelay events="...">` attribute accepts the equivalent space-separated string, which is normalized to this array.)
     * @param string $greeting text played when the relay session starts
     * @param ConversationRelayInterruptible|value-of<ConversationRelayInterruptible> $interruptible Controls when caller input can interrupt assistant speech. `any` allows speech or DTMF interruptions; `none` disables interruptions; `speech` allows speech only; `dtmf` allows DTMF only.
     * @param ConversationRelayInterruptible|value-of<ConversationRelayInterruptible> $interruptibleGreeting Controls when caller input can interrupt assistant speech. `any` allows speech or DTMF interruptions; `none` disables interruptions; `speech` allows speech only; `dtmf` allows DTMF only.
     * @param ConversationRelayInterruptionSettings|ConversationRelayInterruptionSettingsShape $interruptionSettings settings for handling caller interruptions during Conversation Relay speech
     * @param string $language Default language for the relay session. This value is used for both text-to-speech and speech recognition.
     * @param list<ConversationRelayLanguage|ConversationRelayLanguageShape> $languages per-language TTS and transcription settings
     * @param string $provider Structured voice provider. Must be supplied together with `structured_provider`.
     * @param array<string,mixed> $structuredProvider Provider-specific structured voice settings. Must be supplied together with `provider`; Telnyx sends the value as the nested provider configuration for Conversation Relay.
     * @param array<string,mixed> $transcription Not supported for Conversation Relay start requests. Use `transcription_engine` and `transcription_engine_config` instead.
     * @param string|TranscriptionEngine|value-of<TranscriptionEngine> $transcriptionEngine Engine to use for speech recognition. Legacy values `A` - `Google`, `B` - `Telnyx` are supported for backward compatibility. For Conversation Relay, use this field with `transcription_engine_config`; the `transcription` object is not supported. Any other name is the unique name of a community-registered STT engine: its key goes in `transcription_engine_config.api_key_ref` and its model, if any, in `transcription_engine_config.transcription_model` — see [Community STT engines](/docs/voice/stt/community-engines).
     * @param ConversationRelayTranscriptionEngineConfig|ConversationRelayTranscriptionEngineConfigShape $transcriptionEngineConfig Engine-specific transcription settings for Conversation Relay. This accepts the same provider-specific options used by the Call Transcription Start command, such as `transcription_model`, without requiring the engine discriminator to be repeated inside this object. With Deepgram Flux (`deepgram/flux`), `interim_results`, `eot_threshold` and `eager_eot_threshold` control the interim prompts and the `eagerEndOfTurn` and `turnResumed` frames sent to your WebSocket server.
     * @param string $ttsProvider Text-to-speech provider. If omitted, Telnyx derives it from `voice` or `provider`.
     * @param string $url Public alias for `conversation_relay_url`. Must start with `ws://` or `wss://`. If both are present, this value wins.
     * @param string $voice The voice to be used by the voice assistant. Currently we support ElevenLabs, Telnyx and AWS voices.
     *
     *  **Supported Providers:**
     * - **AWS:** Use `AWS.Polly.<VoiceId>` (e.g., `AWS.Polly.Joanna`). For neural voices, which provide more realistic, human-like speech, append `-Neural` to the `VoiceId` (e.g., `AWS.Polly.Joanna-Neural`). Check the [available voices](https://docs.aws.amazon.com/polly/latest/dg/available-voices.html) for compatibility.
     * - **Azure:** Use `Azure.<VoiceId>` (e.g., `Azure.en-CA-ClaraNeural`, `Azure.en-CA-LiamNeural`, `Azure.en-US-BrianMultilingualNeural`, `Azure.en-US-Ava:DragonHDLatestNeural`). For a complete list of voices, go to [Azure Voice Gallery](https://speech.microsoft.com/portal/voicegallery).
     * - **ElevenLabs:** Use `ElevenLabs.<ModelId>.<VoiceId>` (e.g., `ElevenLabs.BaseModel.John`). The `ModelId` part is optional. To use ElevenLabs, you must provide your ElevenLabs API key as an integration secret under `"voice_settings": {"api_key_ref": "<secret_id>"}`. See [integration secrets documentation](https://developers.telnyx.com/api/secrets-manager/integration-secrets/create-integration-secret) for details. Check [available voices](https://elevenlabs.io/docs/api-reference/get-voices).
     *  - **Telnyx:** Use `Telnyx.<model_id>.<voice_id>`
     * - **Inworld:** Use `Inworld.<ModelId>.<VoiceId>` (e.g., `Inworld.Mini.Loretta`, `Inworld.Max.Oliver`, `Inworld.TTS2.Loretta`). Supported models: `Mini`, `Max`, `TTS2`.
     * - **Fish Audio:** Use `FishAudio.<ModelId>.<VoiceId>` (e.g., `FishAudio.s2.1-pro.<reference_id>`). Supported models: `s3-pro`, `s2.1-pro`, `s2-pro`, `drama-3`. `VoiceId` is a Fish Voice-Library reference ID.
     * - **Soniox:** Use `Soniox.<ModelId>.<VoiceId>` (e.g., `Soniox.tts-rt-v2.Emma`). Supported model: `tts-rt-v2`. Browse the catalog via the [Voices API](https://developers.telnyx.com/api-reference/text-to-speech-commands/list-available-voices). Every voice speaks all supported languages; set `language` to the two-letter ISO 639-1 code of the text, for example `it`. SSML is not supported. Use `voice_settings` to configure `speed` (0.7 to 1.3) and `reduce_silence`.
     * - **xAI:** Use `xAI.<VoiceId>` (e.g., `xAI.eve`). Available voices: `eve`, `ara`, `rex`, `sal`, `leo`.
     * - **Humain:** Use `Humain.<VoiceId>` (e.g., `Humain.sara-ar`). Available voices: `sara-en`, `abdulaziz-en`, `sara-ar`, `abdulaziz-ar`, `nourah-ar`, `abdullah-ar`. Native Arabic (Saudi dialect) and English voices only — no `ModelId` segment.
     * @param VoiceSettingsShape4 $voiceSettings The settings associated with the voice selected. `background_audio` sets audio that loops under the relay session for its whole duration.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startConversationRelay(
        string $callControlID,
        \Telnyx\Calls\Actions\ActionStartConversationRelayParams\Assistant|array|null $assistant = null,
        ?string $clientState = null,
        ?string $commandID = null,
        bool $conversationRelayDtmfDetection = false,
        ConversationRelaySettings|array|null $conversationRelaySettings = null,
        ?string $conversationRelayURL = null,
        ?array $customParameters = null,
        bool $dtmfDetection = false,
        ?array $events = null,
        ?string $greeting = null,
        ConversationRelayInterruptible|string $interruptible = 'any',
        ConversationRelayInterruptible|string $interruptibleGreeting = 'any',
        ConversationRelayInterruptionSettings|array|null $interruptionSettings = null,
        string $language = 'en',
        ?array $languages = null,
        ?string $provider = null,
        ?array $structuredProvider = null,
        ?array $transcription = null,
        TranscriptionEngine|string $transcriptionEngine = 'Google',
        ConversationRelayTranscriptionEngineConfig|array|null $transcriptionEngineConfig = null,
        ?string $ttsProvider = null,
        ?string $url = null,
        string $voice = 'Telnyx.KokoroTTS.af',
        ElevenLabsVoiceSettings|array|TelnyxVoiceSettings|AwsVoiceSettings|MinimaxVoiceSettings|AzureVoiceSettings|ResembleVoiceSettings|InworldVoiceSettings|XAIVoiceSettings|SonioxVoiceSettings|null $voiceSettings = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartConversationRelayResponse {
        $params = array_filter(
            [
                'assistant' => $assistant ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'conversationRelayDtmfDetection' => $conversationRelayDtmfDetection,
                'conversationRelaySettings' => $conversationRelaySettings ?? Omitted::VALUE,
                'conversationRelayURL' => $conversationRelayURL ?? Omitted::VALUE,
                'customParameters' => $customParameters ?? Omitted::VALUE,
                'dtmfDetection' => $dtmfDetection,
                'events' => $events ?? Omitted::VALUE,
                'greeting' => $greeting ?? Omitted::VALUE,
                'interruptible' => $interruptible,
                'interruptibleGreeting' => $interruptibleGreeting,
                'interruptionSettings' => $interruptionSettings ?? Omitted::VALUE,
                'language' => $language,
                'languages' => $languages ?? Omitted::VALUE,
                'provider' => $provider ?? Omitted::VALUE,
                'structuredProvider' => $structuredProvider ?? Omitted::VALUE,
                'transcription' => $transcription ?? Omitted::VALUE,
                'transcriptionEngine' => $transcriptionEngine,
                'transcriptionEngineConfig' => $transcriptionEngineConfig ?? Omitted::VALUE,
                'ttsProvider' => $ttsProvider ?? Omitted::VALUE,
                'url' => $url ?? Omitted::VALUE,
                'voice' => $voice,
                'voiceSettings' => $voiceSettings ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startConversationRelay($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Call forking allows you to stream the media from a call to a specific target in realtime.
     * This stream can be used to enable realtime audio analysis to support a
     * variety of use cases, including fraud detection, or the creation of AI-generated audio responses.
     * Requests must specify either the `target` attribute or the `rx` and `tx` attributes.
     *
     * **Expected Webhooks:**
     *
     * - `call.fork.started`
     * - `call.fork.stopped`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $rx the network target, <udp:ip_address:port>, where the call's incoming RTP media packets should be forwarded
     * @param StreamType|value-of<StreamType> $streamType Optionally specify a media type to stream. If `decrypted` selected, Telnyx will decrypt incoming SIP media before forking to the target. `rx` and `tx` are required fields if `decrypted` selected.
     * @param string $tx the network target, <udp:ip_address:port>, where the call's outgoing RTP media packets should be forwarded
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startForking(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $rx = null,
        StreamType|string $streamType = 'decrypted',
        ?string $tx = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartForkingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'rx' => $rx ?? Omitted::VALUE,
                'streamType' => $streamType,
                'tx' => $tx ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startForking($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start noise suppression on an active call to reduce background noise.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param Direction|value-of<Direction> $direction the direction of the audio stream to be noise suppressed
     * @param NoiseSuppressionEngine|value-of<NoiseSuppressionEngine> $noiseSuppressionEngine The engine to use for noise suppression.
     * For backward compatibility, engines A, B, C, and D are also supported, but are deprecated:
     *  A - Denoiser
     *  B - DeepFilterNet
     *  C - Krisp
     *  D - AiCoustics
     * @param NoiseSuppressionEngineConfig|NoiseSuppressionEngineConfigShape $noiseSuppressionEngineConfig Configuration parameters for noise suppression engines. Different engines support different parameters.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startNoiseSuppression(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        Direction|string $direction = 'inbound',
        NoiseSuppressionEngine|string $noiseSuppressionEngine = 'Denoiser',
        NoiseSuppressionEngineConfig|array|null $noiseSuppressionEngineConfig = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartNoiseSuppressionResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'direction' => $direction,
                'noiseSuppressionEngine' => $noiseSuppressionEngine,
                'noiseSuppressionEngineConfig' => $noiseSuppressionEngineConfig ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startNoiseSuppression($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Play an audio file on the call. If multiple play audio commands are issued consecutively,
     * the audio files will be placed in a queue awaiting playback.
     *
     * *Notes:*
     *
     * - When `overlay` is enabled, `target_legs` is limited to `self`.
     * - A customer cannot Play Audio with `overlay=true` unless there is a Play Audio with `overlay=false` actively playing.
     *
     * **Expected Webhooks:**
     *
     * - `call.playback.started`
     * - `call.playback.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param AudioType|value-of<AudioType> $audioType specifies the type of audio provided in `audio_url` or `playback_content`
     * @param string $audioURL The URL of a file to be played back on the call. The URL can point to either a WAV or MP3 file. media_name and audio_url cannot be used together in one request.
     * @param bool $cacheAudio Caches the audio file. Useful when playing the same audio file multiple times during the call.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param LoopcountShape $loop The number of times the audio file should be played. If supplied, the value must be an integer between 1 and 100, or the special string `infinity` for an endless loop.
     * @param string $mediaName The media_name of a file to be played back on the call. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param bool $overlay When enabled, audio will be mixed on top of any other audio that is actively being played back. Note that `overlay: true` will only work if there is another audio file already being played on the call.
     * @param string $playbackContent Allows a user to provide base64 encoded mp3 or wav. Note: when using this parameter, `media_url` and `media_name` in the `playback_started` and `playback_ended` webhooks will be empty
     * @param string $stop When specified, it stops the current audio being played. Specify `current` to stop the current audio being played, and to play the next file in the queue. Specify `all` to stop the current audio file being played and to also clear all audio files from the queue.
     * @param string $targetLegs Specifies the leg or legs on which audio will be played. If supplied, the value must be either `self`, `opposite` or `both`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startPlayback(
        string $callControlID,
        AudioType|string $audioType = 'mp3',
        ?string $audioURL = null,
        bool $cacheAudio = true,
        ?string $clientState = null,
        ?string $commandID = null,
        string|int|null $loop = null,
        ?string $mediaName = null,
        bool $overlay = false,
        ?string $playbackContent = null,
        ?string $stop = null,
        string $targetLegs = 'self',
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartPlaybackResponse {
        $params = array_filter(
            [
                'audioType' => $audioType,
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'cacheAudio' => $cacheAudio,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'loop' => $loop ?? Omitted::VALUE,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'overlay' => $overlay,
                'playbackContent' => $playbackContent ?? Omitted::VALUE,
                'stop' => $stop ?? Omitted::VALUE,
                'targetLegs' => $targetLegs,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startPlayback($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start recording the call. Recording will stop on call hang-up, or can be initiated via the Stop Recording command.
     *
     * **Expected Webhooks:**
     *
     * - `call.recording.saved`
     * - `call.recording.transcription.saved`
     * - `call.recording.error`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param Channels|value-of<Channels> $channels when `dual`, final audio file will be stereo recorded with the first leg on channel A, and the rest on channel B
     * @param Format|value-of<Format> $format The audio file format used when storing the call recording. Can be either `mp3` or `wav`.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $customFileName The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     * @param int $maxLength Defines the maximum length for the recording in seconds. The minimum value is 0. The maximum value is 43,200. The default value is 0 (infinite)
     * @param bool $playBeep if enabled, a beep sound will be played at the start of a recording
     * @param RecordingTrack|value-of<RecordingTrack> $recordingTrack The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     * @param list<Redaction|value-of<Redaction>> $redaction Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     *
     * Note: when redaction is enabled, transcription is forced on and requires a Deepgram transcription engine with an English transcription language.
     * @param int $timeoutSecs The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite)
     * @param bool $transcription Enable post recording transcription. The default value is false.
     * @param \Telnyx\Calls\Actions\ActionStartRecordingParams\TranscriptionEngine|value-of<\Telnyx\Calls\Actions\ActionStartRecordingParams\TranscriptionEngine> $transcriptionEngine Engine to use for speech recognition. `A` - `Google`, `B` - `Telnyx`, `deepgram/nova-3` - `Deepgram Nova-3`, `nvidia/parakeet-v3` - `NVIDIA Parakeet`. Note: `deepgram/nova-3` supports only `en` and `en-{Region}` languages. When `redaction` is set, leave this out or set a Deepgram engine.
     * @param TranscriptionLanguage|value-of<TranscriptionLanguage> $transcriptionLanguage Language code for transcription. Note: Not all languages are supported by all transcription engines (google, telnyx, deepgram). See engine-specific documentation for supported values.
     * @param int $transcriptionMaxSpeakerCount Defines maximum number of speakers in the conversation. Applies to `google` and `nvidia/parakeet-v3` engines only. With `nvidia/parakeet-v3`, it must be from 1 to 8.
     * @param int $transcriptionMinSpeakerCount Defines minimum number of speakers in the conversation. Applies to `google` engine only.
     * @param bool $transcriptionProfanityFilter Enables profanity_filter. Applies to `google` engine only.
     * @param bool $transcriptionSpeakerDiarization Enables speaker diarization. Applies to `google` and `nvidia/parakeet-v3` engines only.
     * @param Trim|value-of<Trim> $trim when set to `trim-silence`, silence will be removed from the beginning and end of the recording
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startRecording(
        string $callControlID,
        Channels|string $channels,
        Format|string $format,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $customFileName = null,
        int $maxLength = 0,
        ?bool $playBeep = null,
        RecordingTrack|string $recordingTrack = 'both',
        ?array $redaction = null,
        int $timeoutSecs = 0,
        bool $transcription = false,
        \Telnyx\Calls\Actions\ActionStartRecordingParams\TranscriptionEngine|string $transcriptionEngine = 'A',
        TranscriptionLanguage|string $transcriptionLanguage = 'en-US',
        int $transcriptionMaxSpeakerCount = 6,
        int $transcriptionMinSpeakerCount = 2,
        bool $transcriptionProfanityFilter = false,
        bool $transcriptionSpeakerDiarization = false,
        Trim|string|null $trim = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartRecordingResponse {
        $params = array_filter(
            [
                'channels' => $channels,
                'format' => $format,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'customFileName' => $customFileName ?? Omitted::VALUE,
                'maxLength' => $maxLength,
                'playBeep' => $playBeep ?? Omitted::VALUE,
                'recordingTrack' => $recordingTrack,
                'redaction' => $redaction ?? Omitted::VALUE,
                'timeoutSecs' => $timeoutSecs,
                'transcription' => $transcription,
                'transcriptionEngine' => $transcriptionEngine,
                'transcriptionLanguage' => $transcriptionLanguage,
                'transcriptionMaxSpeakerCount' => $transcriptionMaxSpeakerCount,
                'transcriptionMinSpeakerCount' => $transcriptionMinSpeakerCount,
                'transcriptionProfanityFilter' => $transcriptionProfanityFilter,
                'transcriptionSpeakerDiarization' => $transcriptionSpeakerDiarization,
                'trim' => $trim ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startRecording($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start siprec session to configured in SIPREC connector SRS.
     *
     * **Expected Webhooks:**
     *
     * - `siprec.started`
     * - `siprec.stopped`
     * - `siprec.failed`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $connectorName name of configured SIPREC connector to be used
     * @param bool $includeMetadataCustomHeaders When set, custom parameters will be added as metadata (recording.session.ExtensionParameters). Otherwise, they’ll be added to sip headers.
     * @param bool $secure Controls whether to encrypt media sent to your SRS using SRTP and TLS. When set you need to configure SRS port in your connector to 5061.
     * @param int $sessionTimeoutSecs Sets `Session-Expires` header to the INVITE. A reinvite is sent every half the value set. Usefull for session keep alive. Minimum value is 90, set to 0 to disable.
     * @param SipTransport|value-of<SipTransport> $sipTransport specifies SIP transport protocol
     * @param SiprecTrack|value-of<SiprecTrack> $siprecTrack specifies which track should be sent on siprec session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startSiprec(
        string $callControlID,
        ?string $clientState = null,
        ?string $connectorName = null,
        ?bool $includeMetadataCustomHeaders = null,
        ?bool $secure = null,
        int $sessionTimeoutSecs = 1800,
        SipTransport|string $sipTransport = 'udp',
        SiprecTrack|string $siprecTrack = 'both_tracks',
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartSiprecResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'connectorName' => $connectorName ?? Omitted::VALUE,
                'includeMetadataCustomHeaders' => $includeMetadataCustomHeaders ?? Omitted::VALUE,
                'secure' => $secure ?? Omitted::VALUE,
                'sessionTimeoutSecs' => $sessionTimeoutSecs,
                'sipTransport' => $sipTransport,
                'siprecTrack' => $siprecTrack,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startSiprec($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start streaming the media from a call to a specific WebSocket address or Dialogflow connection in near-realtime. Audio will be delivered as base64-encoded RTP payload (raw audio), wrapped in JSON payloads.
     *
     * Please find more details about media streaming messages specification under the [link](https://developers.telnyx.com/docs/voice/programmable-voice/media-streaming).
     *
     * **Expected Webhooks:**
     *
     * - `streaming.started`
     * - `streaming.stopped`
     * - `streaming.failed`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param list<CustomParameter|CustomParameterShape> $customParameters custom parameters to be sent as part of the WebSocket connection
     * @param DialogflowConfig|DialogflowConfigShape $dialogflowConfig
     * @param bool $enableDialogflow Enables Dialogflow for the current call. The default value is false.
     * @param bool $enableReconnect Whether Telnyx reconnects to `stream_url` when the WebSocket connection drops unexpectedly. A reconnect uses the same `stream_url`, including its query string, and the same authentication token. Telnyx currently makes up to 4 connection attempts per disconnect, over several seconds. If the connection can't be restored, Telnyx sends a `streaming.failed` webhook and the call continues. When `false`, a disconnect ends the stream; if streaming had already started, Telnyx sends `streaming.stopped` instead of `streaming.failed`. See [Reconnects](https://developers.telnyx.com/docs/voice/programmable-voice/media-streaming#reconnects).
     * @param string $streamAuthToken An authentication token to be sent as part of the WebSocket connection. Maximum length is 4000 characters.
     * @param StreamBidirectionalCodec|value-of<StreamBidirectionalCodec> $streamBidirectionalCodec Indicates codec for bidirectional streaming RTP payloads. Used only with stream_bidirectional_mode=rtp. Case sensitive.
     * @param StreamBidirectionalMode|value-of<StreamBidirectionalMode> $streamBidirectionalMode configures method of bidirectional streaming (mp3, rtp)
     * @param StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate> $streamBidirectionalSamplingRate audio sampling rate
     * @param StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs> $streamBidirectionalTargetLegs specifies which call legs should receive the bidirectional stream audio
     * @param StreamCodec|value-of<StreamCodec> $streamCodec Specifies the codec to be used for the streamed audio. When set to 'default' or when transcoding is not possible, the codec from the call will be used.
     * @param \Telnyx\Calls\Actions\ActionStartStreamingParams\StreamTrack|value-of<\Telnyx\Calls\Actions\ActionStartStreamingParams\StreamTrack> $streamTrack specifies which track should be streamed
     * @param string $streamURL the destination WebSocket address where the stream is going to be delivered
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startStreaming(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?array $customParameters = null,
        DialogflowConfig|array|null $dialogflowConfig = null,
        bool $enableDialogflow = false,
        bool $enableReconnect = true,
        ?string $streamAuthToken = null,
        StreamBidirectionalCodec|string $streamBidirectionalCodec = 'PCMU',
        StreamBidirectionalMode|string $streamBidirectionalMode = 'mp3',
        StreamBidirectionalSamplingRate|int $streamBidirectionalSamplingRate = 8000,
        StreamBidirectionalTargetLegs|string $streamBidirectionalTargetLegs = 'self',
        StreamCodec|string $streamCodec = 'default',
        \Telnyx\Calls\Actions\ActionStartStreamingParams\StreamTrack|string $streamTrack = 'inbound_track',
        ?string $streamURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartStreamingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'customParameters' => $customParameters ?? Omitted::VALUE,
                'dialogflowConfig' => $dialogflowConfig ?? Omitted::VALUE,
                'enableDialogflow' => $enableDialogflow,
                'enableReconnect' => $enableReconnect,
                'streamAuthToken' => $streamAuthToken ?? Omitted::VALUE,
                'streamBidirectionalCodec' => $streamBidirectionalCodec,
                'streamBidirectionalMode' => $streamBidirectionalMode,
                'streamBidirectionalSamplingRate' => $streamBidirectionalSamplingRate,
                'streamBidirectionalTargetLegs' => $streamBidirectionalTargetLegs,
                'streamCodec' => $streamCodec,
                'streamTrack' => $streamTrack,
                'streamURL' => $streamURL ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startStreaming($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start real-time transcription. Transcription will stop on call hang-up, or can be initiated via the Transcription stop command.
     *
     * **Expected Webhooks:**
     *
     * - `call.transcription`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string|\Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngine|value-of<\Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngine> $transcriptionEngine Engine to use for speech recognition. Legacy values `A` - `Google`, `B` - `Telnyx` are supported for backward compatibility. Any other name is the unique name of a community-registered STT engine, called with the key in `transcription_engine_config.api_key_ref` — see [Community STT engines](/docs/voice/stt/community-engines).
     * @param TranscriptionEngineConfigShape $transcriptionEngineConfig Engine-specific settings. For a built-in engine, the object matching `transcription_engine`. For a community engine, its settings: the required `api_key_ref`, and an optional `transcription_model`, `language` and `interim_results`.
     * @param string $transcriptionTracks Indicates which leg of the call will be transcribed. Use `inbound` for the leg that requested the transcription, `outbound` for the other leg, and `both` for both legs of the call. Will default to `inbound`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startTranscription(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        \Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngine|string $transcriptionEngine = 'Google',
        TranscriptionEngineGoogleConfig|array|TranscriptionEngineTelnyxConfig|DeepgramNova2Config|DeepgramNova2SpecialtyConfig|DeepgramNova3Config|DeepgramNova3MedicalConfig|DeepgramFluxConfig|DeepgramFluxMultiConfig|TranscriptionEngineAzureConfig|TranscriptionEngineXaiConfig|TranscriptionEngineAssemblyaiConfig|TranscriptionEngineSpeechmaticsConfig|TranscriptionEngineSonioxConfig|TranscriptionEngineParakeetConfig|TranscriptionEngineHumainConfig|TranscriptionEngineReson8Config|TranscriptionEngineFishAudioConfig|TranscriptionEngineCohereConfig|TranscriptionEngineAConfig|TranscriptionEngineBConfig|TranscriptionEngineCommunityConfig|null $transcriptionEngineConfig = null,
        string $transcriptionTracks = 'inbound',
        RequestOptions|array|null $requestOptions = null,
    ): ActionStartTranscriptionResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'transcriptionEngine' => $transcriptionEngine,
                'transcriptionEngineConfig' => $transcriptionEngineConfig ?? Omitted::VALUE,
                'transcriptionTracks' => $transcriptionTracks,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startTranscription($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stops the AI assistant currently engaged on the call. The call remains active and can continue with other call control commands.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopAIAssistant(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopAIAssistantResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopAIAssistant($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop the active Conversation Relay session on a call.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to subsequent webhooks. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopConversationRelay(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopConversationRelayResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopConversationRelay($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop forking a call.
     *
     * **Expected Webhooks:**
     *
     * - `call.fork.stopped`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param \Telnyx\Calls\Actions\ActionStopForkingParams\StreamType|value-of<\Telnyx\Calls\Actions\ActionStopForkingParams\StreamType> $streamType Optionally specify a `stream_type`. This should match the `stream_type` that was used in `fork_start` command to properly stop the fork.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopForking(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        \Telnyx\Calls\Actions\ActionStopForkingParams\StreamType|string $streamType = 'raw',
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopForkingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'streamType' => $streamType,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopForking($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop current gather.
     *
     * **Expected Webhooks:**
     *
     * - `call.gather.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopGather(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopGatherResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopGather($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop noise suppression previously started on an active call.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopNoiseSuppression(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopNoiseSuppressionResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopNoiseSuppression($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop audio being played on the call.
     *
     * **Expected Webhooks:**
     *
     * - `call.playback.ended` or `call.speak.ended`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param bool $overlay when enabled, it stops the audio being played in the overlay queue
     * @param string $stop Use `current` to stop the current audio being played. Use `all` to stop the current audio file being played and clear all audio files from the queue.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopPlayback(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        bool $overlay = false,
        string $stop = 'all',
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopPlaybackResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'overlay' => $overlay,
                'stop' => $stop,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopPlayback($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop recording the call.
     *
     * **Expected Webhooks:**
     *
     * - `call.recording.saved`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $recordingID uniquely identifies the resource
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopRecording(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $recordingID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopRecordingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'recordingID' => $recordingID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopRecording($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop SIPREC session.
     *
     * **Expected Webhooks:**
     *
     * - `siprec.stopped`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopSiprec(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopSiprecResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopSiprec($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop streaming a call to a WebSocket.
     *
     * **Expected Webhooks:**
     *
     * - `streaming.stopped`
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $streamID Identifies the stream. If the `stream_id` is not provided the command stops all streams associated with a given `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopStreaming(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $streamID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopStreamingResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'streamID' => $streamID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopStreaming($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stops real-time transcription on the call. Transcription webhooks cease once the command takes effect; the call itself is unaffected.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stopTranscription(
        string $callControlID,
        ?string $clientState = null,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopTranscriptionResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stopTranscription($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Switch the supervisor role for a bridged call. This allows switching between different supervisor modes during an active call
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param Role|value-of<Role> $role The supervisor role to switch to. 'barge' allows speaking to both parties, 'whisper' allows speaking to caller only, 'monitor' allows listening only.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function switchSupervisorRole(
        string $callControlID,
        Role|string $role,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSwitchSupervisorRoleResponse {
        $params = ['role' => $role];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->switchSupervisorRole($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Transfer a call to a new destination. If the transfer is unsuccessful, a `call.hangup` webhook for the other call (Leg B) will be sent indicating that the transfer could not be completed. The original call will remain active and may be issued additional commands, potentially transfering the call to an alternate destination.
     *
     * **Expected Webhooks:**
     *
     * - `call.initiated`
     * - `call.bridged` to Leg B
     * - `call.answered` or `call.hangup`
     * - `call.machine.detection.ended` if `answering_machine_detection` was requested
     * - `call.machine.greeting.ended` if `answering_machine_detection` was requested to detect the end of machine greeting
     * - `call.machine.premium.detection.ended` if `answering_machine_detection=premium` was requested
     * - `call.machine.premium.greeting.ended` if `answering_machine_detection=premium` was requested and a beep was detected
     * - `call.machine.premium.call_screening.detected` if `answering_machine_detection=premium_ios_call_screening_detection` was requested and an Apple Call Screening tone was detected
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $to The DID or SIP URI to dial out to. For SIP URI destinations, append `;secure=true` or `;secure=srtp` to enable SRTP media encryption for that endpoint, or `;secure=dtls` to enable DTLS media encryption for that endpoint. If `media_encryption` is set to `SRTP` or `DTLS`, it takes precedence over any per-endpoint `secure` URI parameter. You may also append a comma followed by DTMF digits (e.g. `+18004247767,200`) to play those digits as DTMF once the transfer destination answers — equivalent to setting `send_digits_on_answer` separately. If both are present, the explicit `send_digits_on_answer` parameter takes precedence.
     * @param AnsweringMachineDetection|value-of<AnsweringMachineDetection> $answeringMachineDetection Enables Answering Machine Detection. When a call is answered, Telnyx runs real-time detection to determine if it was picked up by a human or a machine and sends an `call.machine.detection.ended` webhook with the analysis result. If 'greeting_end' or 'detect_words' is used and a 'machine' is detected, you will receive another 'call.machine.greeting.ended' webhook when the answering machine greeting ends with a beep or silence. If `detect_beep` is used, you will only receive 'call.machine.greeting.ended' if a beep is detected. If `answering_machine_detection` is set to `premium_ios_call_screening_detection`, Premium AMD runs with iOS Call Screening support: after an initial `machine` result, Telnyx listens for the iOS call-screening prompt to end or for an Apple Call Screening tone, sends `call.machine.premium.greeting.ended` with `result=prompt_ended` or `call.machine.premium.call_screening.detected` with `result=screening` respectively. When the Apple Call Screening tone is detected, Premium AMD is restarted on the screened call and a `call.machine.premium.detection.ended` webhook with the post-screening classification follows.
     * @param AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape $answeringMachineDetectionConfig Optional configuration parameters to modify 'answering_machine_detection' performance. Only `total_analysis_time_millis` and `greeting_duration_millis` parameters are applicable when `premium` is selected as answering_machine_detection. `prompt_end_timeout_millis` is additionally applicable when `premium_ios_call_screening_detection` is selected.
     * @param string $audioURL The URL of a file to be played back when the transfer destination answers before bridging the call. The URL can point to either a WAV or MP3 file. media_name and audio_url cannot be used together in one request.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param list<CustomSipHeader|CustomSipHeaderShape> $customHeaders custom headers to be added to the SIP INVITE
     * @param string $diversion The `to` number of an active inbound call, in +E164 format. Telnyx checks whether there is currently an active inbound call where `to` matches this `diversion` value and `from` matches the `from` number supplied for this request. If such a call exists, the `from` number is treated as verified (since it is already on an active inbound call to you) and can be used as the caller id for this outbound call.
     * @param bool $earlyMedia if set to false, early media will not be passed to the originating leg
     * @param string $from The `from` number to be used as the caller id presented to the destination (`to` number). The number should be in +E164 format. This attribute will default to the `to` number of the original call if omitted.
     * @param string $fromDisplayName The `from_display_name` string to be used as the caller id name (SIP From Display Name) presented to the destination (`to` number). The string should have a maximum of 128 characters, containing only letters, numbers, spaces, and -_~!.+ special characters. If ommited, the display name will be the same as the number in the `from` field.
     * @param MediaEncryption|value-of<MediaEncryption> $mediaEncryption Defines whether media should be encrypted on the new call leg. For SIP URI destinations, media encryption can also be requested per endpoint with the `secure` URI parameter: `;secure=true` or `;secure=srtp` enables SRTP, and `;secure=dtls` enables DTLS. This parameter, when set to `SRTP` or `DTLS`, takes precedence over the per-endpoint `secure` value.
     * @param string $mediaName The media_name of a file to be played back when the transfer destination answers before bridging the call. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param \Telnyx\Calls\Actions\ActionTransferParams\MuteDtmf|value-of<\Telnyx\Calls\Actions\ActionTransferParams\MuteDtmf> $muteDtmf When enabled, DTMF tones are not passed to the call participant. The webhooks containing the DTMF information will be sent.
     * @param \Telnyx\Calls\Actions\ActionTransferParams\ParkAfterUnbridge|value-of<\Telnyx\Calls\Actions\ActionTransferParams\ParkAfterUnbridge> $parkAfterUnbridge Specifies behavior after the bridge ends (i.e. the opposite leg either hangs up or is transferred). If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg.
     * @param string $preferredCodecs The list of comma-separated codecs in order of preference to be used during the call. The codecs supported are `G722`, `PCMU`, `PCMA`, `G729`, `OPUS`, `VP8`, `H264`, `AMR-WB`.
     * @param Privacy|value-of<Privacy> $privacy Indicates the privacy level to be used for the call. When set to `id`, caller ID information (name and number) will be hidden from the called party. When set to `none` or omitted, caller ID will be shown normally.
     * @param \Telnyx\Calls\Actions\ActionTransferParams\Record|value-of<\Telnyx\Calls\Actions\ActionTransferParams\Record> $record Start recording automatically after an event. Disabled by default.
     * @param \Telnyx\Calls\Actions\ActionTransferParams\RecordChannels|value-of<\Telnyx\Calls\Actions\ActionTransferParams\RecordChannels> $recordChannels defines which channel should be recorded ('single' or 'dual') when `record` is specified
     * @param string $recordCustomFileName The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     * @param \Telnyx\Calls\Actions\ActionTransferParams\RecordFormat|value-of<\Telnyx\Calls\Actions\ActionTransferParams\RecordFormat> $recordFormat defines the format of the recording ('wav' or 'mp3') when `record` is specified
     * @param int $recordMaxLength Defines the maximum length for the recording in seconds when `record` is specified. The minimum value is 0. The maximum value is 43200. The default value is 0 (infinite).
     * @param list<\Telnyx\Calls\Actions\ActionTransferParams\RecordRedaction|value-of<\Telnyx\Calls\Actions\ActionTransferParams\RecordRedaction>> $recordRedaction Applies to the recording started with `record`. Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     * @param int $recordTimeoutSecs The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected when `record` is specified. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     * @param \Telnyx\Calls\Actions\ActionTransferParams\RecordTrack|value-of<\Telnyx\Calls\Actions\ActionTransferParams\RecordTrack> $recordTrack The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     * @param \Telnyx\Calls\Actions\ActionTransferParams\RecordTrim|value-of<\Telnyx\Calls\Actions\ActionTransferParams\RecordTrim> $recordTrim when set to `trim-silence`, silence will be removed from the beginning and end of the recording
     * @param string $sendDigitsOnAnswer DTMF digits to send automatically after the transfer destination answers. Useful for reaching an extension behind an IVR (e.g. `"200"` to dial extension 200 once the called party picks up). Allowed characters: `0-9`, `A-D`, `w` (0.5s pause), `W` (1s pause), `*`, `#`. Maximum 64 characters. When omitted, no automatic DTMF is sent. May also be supplied inline by appending `,<digits>` to `to` (e.g. `to=+18004247767,200`); if both forms are present, this explicit field takes precedence.
     * @param string $sipAuthPassword SIP Authentication password used for SIP challenges
     * @param string $sipAuthUsername SIP Authentication username used for SIP challenges
     * @param list<SipHeader|SipHeaderShape> $sipHeaders SIP headers to be added to the SIP INVITE. Currently only User-to-User header is supported.
     * @param SipRegion|value-of<SipRegion> $sipRegion defines the SIP region to be used for the call
     * @param SipTransportProtocol|value-of<SipTransportProtocol> $sipTransportProtocol defines SIP transport protocol to be used on the call
     * @param SoundModifications|SoundModificationsShape $soundModifications use this field to modify sound effects, for example adjust the pitch
     * @param string $targetLegClientState Use this field to add state to every subsequent webhook for the new leg. It must be a valid Base-64 encoded string.
     * @param int $timeLimitSecs Sets the maximum duration of a Call Control Leg in seconds. If the time limit is reached, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `time_limit` will be sent. For example, by setting a time limit of 120 seconds, a Call Leg will be automatically terminated two minutes after being answered. The default time limit is 14,400 seconds (4 hours). The maximum allowed call length is 43,200 seconds (12 hours).
     * @param int $timeoutSecs The number of seconds that Telnyx will wait for the call to be answered by the destination to which it is being transferred. If the timeout is reached before an answer is received, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `timeout` will be sent. Minimum value is 5 seconds. Maximum value is 600 seconds.
     * @param array<string,\Telnyx\Calls\Actions\ActionTransferParams\WebhookRetriesPolicy|WebhookRetriesPolicyShape1> $webhookRetriesPolicies A map of event types to retry policies. Each retry policy contains an array of `retries_ms` specifying the delays between retry attempts in milliseconds. Maximum 5 retries, total delay cannot exceed 60 seconds.
     * @param string $webhookURL use this field to override the URL for which Telnyx will send subsequent webhooks to for this call
     * @param \Telnyx\Calls\Actions\ActionTransferParams\WebhookURLMethod|value-of<\Telnyx\Calls\Actions\ActionTransferParams\WebhookURLMethod> $webhookURLMethod HTTP request type used for `webhook_url`
     * @param array<string,list<string>> $webhookURLs A map of event types to arrays of webhook URLs. When an event of the specified type occurs, the webhook URLs associated with that event type will be called instead of `webhook_url`. Events not mapped here will use the default `webhook_url`.
     * @param \Telnyx\Calls\Actions\ActionTransferParams\WebhookURLsMethod|value-of<\Telnyx\Calls\Actions\ActionTransferParams\WebhookURLsMethod> $webhookURLsMethod HTTP request method to invoke `webhook_urls`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function transfer(
        string $callControlID,
        string $to,
        AnsweringMachineDetection|string $answeringMachineDetection = 'disabled',
        AnsweringMachineDetectionConfig|array|null $answeringMachineDetectionConfig = null,
        ?string $audioURL = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ?array $customHeaders = null,
        ?string $diversion = null,
        bool $earlyMedia = true,
        ?string $from = null,
        ?string $fromDisplayName = null,
        MediaEncryption|string $mediaEncryption = 'disabled',
        ?string $mediaName = null,
        \Telnyx\Calls\Actions\ActionTransferParams\MuteDtmf|string $muteDtmf = 'none',
        \Telnyx\Calls\Actions\ActionTransferParams\ParkAfterUnbridge|string|null $parkAfterUnbridge = null,
        ?string $preferredCodecs = null,
        Privacy|string|null $privacy = null,
        \Telnyx\Calls\Actions\ActionTransferParams\Record|string|null $record = null,
        \Telnyx\Calls\Actions\ActionTransferParams\RecordChannels|string $recordChannels = 'dual',
        ?string $recordCustomFileName = null,
        \Telnyx\Calls\Actions\ActionTransferParams\RecordFormat|string $recordFormat = 'mp3',
        int $recordMaxLength = 0,
        ?array $recordRedaction = null,
        int $recordTimeoutSecs = 0,
        \Telnyx\Calls\Actions\ActionTransferParams\RecordTrack|string $recordTrack = 'both',
        \Telnyx\Calls\Actions\ActionTransferParams\RecordTrim|string|null $recordTrim = null,
        ?string $sendDigitsOnAnswer = null,
        ?string $sipAuthPassword = null,
        ?string $sipAuthUsername = null,
        ?array $sipHeaders = null,
        SipRegion|string $sipRegion = 'US',
        SipTransportProtocol|string $sipTransportProtocol = 'UDP',
        SoundModifications|array|null $soundModifications = null,
        ?string $targetLegClientState = null,
        int $timeLimitSecs = 14400,
        int $timeoutSecs = 30,
        ?array $webhookRetriesPolicies = null,
        ?string $webhookURL = null,
        \Telnyx\Calls\Actions\ActionTransferParams\WebhookURLMethod|string $webhookURLMethod = 'POST',
        ?array $webhookURLs = null,
        \Telnyx\Calls\Actions\ActionTransferParams\WebhookURLsMethod|string $webhookURLsMethod = 'POST',
        RequestOptions|array|null $requestOptions = null,
    ): ActionTransferResponse {
        $params = array_filter(
            [
                'to' => $to,
                'answeringMachineDetection' => $answeringMachineDetection,
                'answeringMachineDetectionConfig' => $answeringMachineDetectionConfig ?? Omitted::VALUE,
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'customHeaders' => $customHeaders ?? Omitted::VALUE,
                'diversion' => $diversion ?? Omitted::VALUE,
                'earlyMedia' => $earlyMedia,
                'from' => $from ?? Omitted::VALUE,
                'fromDisplayName' => $fromDisplayName ?? Omitted::VALUE,
                'mediaEncryption' => $mediaEncryption,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'muteDtmf' => $muteDtmf,
                'parkAfterUnbridge' => $parkAfterUnbridge ?? Omitted::VALUE,
                'preferredCodecs' => $preferredCodecs ?? Omitted::VALUE,
                'privacy' => $privacy ?? Omitted::VALUE,
                'record' => $record ?? Omitted::VALUE,
                'recordChannels' => $recordChannels,
                'recordCustomFileName' => $recordCustomFileName ?? Omitted::VALUE,
                'recordFormat' => $recordFormat,
                'recordMaxLength' => $recordMaxLength,
                'recordRedaction' => $recordRedaction ?? Omitted::VALUE,
                'recordTimeoutSecs' => $recordTimeoutSecs,
                'recordTrack' => $recordTrack,
                'recordTrim' => $recordTrim ?? Omitted::VALUE,
                'sendDigitsOnAnswer' => $sendDigitsOnAnswer ?? Omitted::VALUE,
                'sipAuthPassword' => $sipAuthPassword ?? Omitted::VALUE,
                'sipAuthUsername' => $sipAuthUsername ?? Omitted::VALUE,
                'sipHeaders' => $sipHeaders ?? Omitted::VALUE,
                'sipRegion' => $sipRegion,
                'sipTransportProtocol' => $sipTransportProtocol,
                'soundModifications' => $soundModifications ?? Omitted::VALUE,
                'targetLegClientState' => $targetLegClientState ?? Omitted::VALUE,
                'timeLimitSecs' => $timeLimitSecs,
                'timeoutSecs' => $timeoutSecs,
                'webhookRetriesPolicies' => $webhookRetriesPolicies ?? Omitted::VALUE,
                'webhookURL' => $webhookURL ?? Omitted::VALUE,
                'webhookURLMethod' => $webhookURLMethod,
                'webhookURLs' => $webhookURLs ?? Omitted::VALUE,
                'webhookURLsMethod' => $webhookURLsMethod,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->transfer($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates the client state associated with the call. Client state is an opaque value echoed back in subsequent webhooks for the call, letting you correlate events with your application's state.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateClientState(
        string $callControlID,
        string $clientState,
        RequestOptions|array|null $requestOptions = null,
    ): ActionUpdateClientStateResponse {
        $params = ['clientState' => $clientState];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateClientState($callControlID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
