<?php

declare(strict_types=1);

namespace Telnyx\Services\Calls;

use Telnyx\AI\Assistants\Assistant;
use Telnyx\Calls\Actions\ActionAddAIAssistantMessagesParams;
use Telnyx\Calls\Actions\ActionAddAIAssistantMessagesResponse;
use Telnyx\Calls\Actions\ActionAnswerParams;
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
use Telnyx\Calls\Actions\ActionBridgeParams;
use Telnyx\Calls\Actions\ActionBridgeParams\MuteDtmf;
use Telnyx\Calls\Actions\ActionBridgeParams\ParkAfterUnbridge;
use Telnyx\Calls\Actions\ActionBridgeParams\Ringtone;
use Telnyx\Calls\Actions\ActionBridgeResponse;
use Telnyx\Calls\Actions\ActionEnqueueParams;
use Telnyx\Calls\Actions\ActionEnqueueResponse;
use Telnyx\Calls\Actions\ActionGatherParams;
use Telnyx\Calls\Actions\ActionGatherResponse;
use Telnyx\Calls\Actions\ActionGatherUsingAIParams;
use Telnyx\Calls\Actions\ActionGatherUsingAIParams\MessageHistory;
use Telnyx\Calls\Actions\ActionGatherUsingAIResponse;
use Telnyx\Calls\Actions\ActionGatherUsingAudioParams;
use Telnyx\Calls\Actions\ActionGatherUsingAudioResponse;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\Language;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\PayloadType;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakParams\ServiceLevel;
use Telnyx\Calls\Actions\ActionGatherUsingSpeakResponse;
use Telnyx\Calls\Actions\ActionHangupParams;
use Telnyx\Calls\Actions\ActionHangupResponse;
use Telnyx\Calls\Actions\ActionJoinAIAssistantParams;
use Telnyx\Calls\Actions\ActionJoinAIAssistantResponse;
use Telnyx\Calls\Actions\ActionLeaveQueueParams;
use Telnyx\Calls\Actions\ActionLeaveQueueResponse;
use Telnyx\Calls\Actions\ActionPauseRecordingParams;
use Telnyx\Calls\Actions\ActionPauseRecordingResponse;
use Telnyx\Calls\Actions\ActionPayParams;
use Telnyx\Calls\Actions\ActionPayParams\PaymentMethod;
use Telnyx\Calls\Actions\ActionPayParams\Prompts;
use Telnyx\Calls\Actions\ActionPayParams\TransactionType;
use Telnyx\Calls\Actions\ActionPayParams\ValidCardType;
use Telnyx\Calls\Actions\ActionPayParams\VoiceSettings;
use Telnyx\Calls\Actions\ActionPayResponse;
use Telnyx\Calls\Actions\ActionReferParams;
use Telnyx\Calls\Actions\ActionReferResponse;
use Telnyx\Calls\Actions\ActionRejectParams;
use Telnyx\Calls\Actions\ActionRejectParams\Cause;
use Telnyx\Calls\Actions\ActionRejectResponse;
use Telnyx\Calls\Actions\ActionResumeRecordingParams;
use Telnyx\Calls\Actions\ActionResumeRecordingResponse;
use Telnyx\Calls\Actions\ActionSendDtmfParams;
use Telnyx\Calls\Actions\ActionSendDtmfResponse;
use Telnyx\Calls\Actions\ActionSendSipInfoParams;
use Telnyx\Calls\Actions\ActionSendSipInfoResponse;
use Telnyx\Calls\Actions\ActionSpeakParams;
use Telnyx\Calls\Actions\ActionSpeakParams\TargetLegs;
use Telnyx\Calls\Actions\ActionSpeakResponse;
use Telnyx\Calls\Actions\ActionStartAIAssistantParams;
use Telnyx\Calls\Actions\ActionStartAIAssistantResponse;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\ConversationRelaySettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayResponse;
use Telnyx\Calls\Actions\ActionStartForkingParams;
use Telnyx\Calls\Actions\ActionStartForkingParams\StreamType;
use Telnyx\Calls\Actions\ActionStartForkingResponse;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\Direction;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\NoiseSuppressionEngine;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionParams\NoiseSuppressionEngineConfig;
use Telnyx\Calls\Actions\ActionStartNoiseSuppressionResponse;
use Telnyx\Calls\Actions\ActionStartPlaybackParams;
use Telnyx\Calls\Actions\ActionStartPlaybackParams\AudioType;
use Telnyx\Calls\Actions\ActionStartPlaybackResponse;
use Telnyx\Calls\Actions\ActionStartRecordingParams;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Channels;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Format;
use Telnyx\Calls\Actions\ActionStartRecordingParams\RecordingTrack;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Redaction;
use Telnyx\Calls\Actions\ActionStartRecordingParams\TranscriptionEngine;
use Telnyx\Calls\Actions\ActionStartRecordingParams\TranscriptionLanguage;
use Telnyx\Calls\Actions\ActionStartRecordingParams\Trim;
use Telnyx\Calls\Actions\ActionStartRecordingResponse;
use Telnyx\Calls\Actions\ActionStartSiprecParams;
use Telnyx\Calls\Actions\ActionStartSiprecParams\SiprecTrack;
use Telnyx\Calls\Actions\ActionStartSiprecParams\SipTransport;
use Telnyx\Calls\Actions\ActionStartSiprecResponse;
use Telnyx\Calls\Actions\ActionStartStreamingParams;
use Telnyx\Calls\Actions\ActionStartStreamingParams\CustomParameter;
use Telnyx\Calls\Actions\ActionStartStreamingResponse;
use Telnyx\Calls\Actions\ActionStartTranscriptionParams;
use Telnyx\Calls\Actions\ActionStartTranscriptionResponse;
use Telnyx\Calls\Actions\ActionStopAIAssistantParams;
use Telnyx\Calls\Actions\ActionStopAIAssistantResponse;
use Telnyx\Calls\Actions\ActionStopConversationRelayParams;
use Telnyx\Calls\Actions\ActionStopConversationRelayResponse;
use Telnyx\Calls\Actions\ActionStopForkingParams;
use Telnyx\Calls\Actions\ActionStopForkingResponse;
use Telnyx\Calls\Actions\ActionStopGatherParams;
use Telnyx\Calls\Actions\ActionStopGatherResponse;
use Telnyx\Calls\Actions\ActionStopNoiseSuppressionParams;
use Telnyx\Calls\Actions\ActionStopNoiseSuppressionResponse;
use Telnyx\Calls\Actions\ActionStopPlaybackParams;
use Telnyx\Calls\Actions\ActionStopPlaybackResponse;
use Telnyx\Calls\Actions\ActionStopRecordingParams;
use Telnyx\Calls\Actions\ActionStopRecordingResponse;
use Telnyx\Calls\Actions\ActionStopSiprecParams;
use Telnyx\Calls\Actions\ActionStopSiprecResponse;
use Telnyx\Calls\Actions\ActionStopStreamingParams;
use Telnyx\Calls\Actions\ActionStopStreamingResponse;
use Telnyx\Calls\Actions\ActionStopTranscriptionParams;
use Telnyx\Calls\Actions\ActionStopTranscriptionResponse;
use Telnyx\Calls\Actions\ActionSwitchSupervisorRoleParams;
use Telnyx\Calls\Actions\ActionSwitchSupervisorRoleParams\Role;
use Telnyx\Calls\Actions\ActionSwitchSupervisorRoleResponse;
use Telnyx\Calls\Actions\ActionTransferParams;
use Telnyx\Calls\Actions\ActionTransferParams\AnsweringMachineDetection;
use Telnyx\Calls\Actions\ActionTransferParams\AnsweringMachineDetectionConfig;
use Telnyx\Calls\Actions\ActionTransferParams\MediaEncryption;
use Telnyx\Calls\Actions\ActionTransferParams\Privacy;
use Telnyx\Calls\Actions\ActionTransferParams\SipRegion;
use Telnyx\Calls\Actions\ActionTransferParams\SipTransportProtocol;
use Telnyx\Calls\Actions\ActionTransferResponse;
use Telnyx\Calls\Actions\ActionUpdateClientStateParams;
use Telnyx\Calls\Actions\ActionUpdateClientStateResponse;
use Telnyx\Calls\Actions\AIAssistantJoinParticipant;
use Telnyx\Calls\Actions\ConversationRelayInterruptible;
use Telnyx\Calls\Actions\ConversationRelayTranscriptionEngineConfig;
use Telnyx\Calls\Actions\GoogleTranscriptionLanguage;
use Telnyx\Calls\Actions\InterruptionSettings;
use Telnyx\Calls\Actions\TranscriptionConfig;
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
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Calls\ActionsRawContract;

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
final class ActionsRawService implements ActionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Add messages to the conversation started by an AI assistant on the call.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   messages?: list<MessageShape>,
     *   triggerResponse?: bool,
     * }|ActionAddAIAssistantMessagesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionAddAIAssistantMessagesResponse>
     *
     * @throws APIException
     */
    public function addAIAssistantMessages(
        string $callControlID,
        array|ActionAddAIAssistantMessagesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionAddAIAssistantMessagesParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/ai_assistant_add_messages', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionAddAIAssistantMessagesResponse::class,
        );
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
     * @param array{
     *   assistant?: CallAssistantRequest|CallAssistantRequestShape,
     *   billingGroupID?: string,
     *   clientState?: string,
     *   commandID?: string,
     *   conversationRelayConfig?: ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape,
     *   customHeaders?: list<CustomSipHeader|CustomSipHeaderShape>,
     *   deepfakeDetection?: DeepfakeDetection|DeepfakeDetectionShape,
     *   enableReconnect?: bool,
     *   preferredCodecs?: PreferredCodecs|value-of<PreferredCodecs>,
     *   record?: Record|value-of<Record>,
     *   recordChannels?: RecordChannels|value-of<RecordChannels>,
     *   recordCustomFileName?: string,
     *   recordFormat?: RecordFormat|value-of<RecordFormat>,
     *   recordMaxLength?: int,
     *   recordRedaction?: list<RecordRedaction|value-of<RecordRedaction>>,
     *   recordTimeoutSecs?: int,
     *   recordTrack?: RecordTrack|value-of<RecordTrack>,
     *   recordTrim?: RecordTrim|value-of<RecordTrim>,
     *   sendSilenceWhenIdle?: bool,
     *   sipHeaders?: list<SipHeader|SipHeaderShape>,
     *   soundModifications?: SoundModifications|SoundModificationsShape,
     *   streamBidirectionalCodec?: StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>,
     *   streamBidirectionalMode?: StreamBidirectionalMode|value-of<StreamBidirectionalMode>,
     *   streamBidirectionalTargetLegs?: StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs>,
     *   streamCodec?: StreamCodec|value-of<StreamCodec>,
     *   streamTrack?: StreamTrack|value-of<StreamTrack>,
     *   streamURL?: string,
     *   transcription?: bool,
     *   transcriptionConfig?: TranscriptionStartRequest|TranscriptionStartRequestShape,
     *   webhookRetriesPolicies?: array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape>,
     *   webhookURL?: string,
     *   webhookURLMethod?: WebhookURLMethod|value-of<WebhookURLMethod>,
     *   webhookURLs?: array<string,list<string>>,
     *   webhookURLsMethod?: WebhookURLsMethod|value-of<WebhookURLsMethod>,
     * }|ActionAnswerParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionAnswerResponse>
     *
     * @throws APIException
     */
    public function answer(
        string $callControlID,
        array|ActionAnswerParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionAnswerParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/answer', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionAnswerResponse::class,
        );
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
     * @param array{
     *   callControlIDToBridgeWith?: string,
     *   clientState?: string,
     *   commandID?: string,
     *   holdAfterUnbridge?: bool,
     *   muteDtmf?: MuteDtmf|value-of<MuteDtmf>,
     *   parkAfterUnbridge?: ParkAfterUnbridge|value-of<ParkAfterUnbridge>,
     *   playRingtone?: bool,
     *   preventDoubleBridge?: bool,
     *   queue?: string,
     *   record?: ActionBridgeParams\Record|value-of<ActionBridgeParams\Record>,
     *   recordChannels?: ActionBridgeParams\RecordChannels|value-of<ActionBridgeParams\RecordChannels>,
     *   recordCustomFileName?: string,
     *   recordFormat?: ActionBridgeParams\RecordFormat|value-of<ActionBridgeParams\RecordFormat>,
     *   recordMaxLength?: int,
     *   recordRedaction?: list<ActionBridgeParams\RecordRedaction|value-of<ActionBridgeParams\RecordRedaction>>,
     *   recordTimeoutSecs?: int,
     *   recordTrack?: ActionBridgeParams\RecordTrack|value-of<ActionBridgeParams\RecordTrack>,
     *   recordTrim?: ActionBridgeParams\RecordTrim|value-of<ActionBridgeParams\RecordTrim>,
     *   ringtone?: value-of<Ringtone>,
     *   videoRoomContext?: string,
     *   videoRoomID?: string,
     * }|ActionBridgeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionBridgeResponse>
     *
     * @throws APIException
     */
    public function bridge(
        string $callControlIDToBridge,
        array|ActionBridgeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionBridgeParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/bridge', $callControlIDToBridge],
            body: (object) $parsed,
            options: $options,
            convert: ActionBridgeResponse::class,
        );
    }

    /**
     * @api
     *
     * Places the call into a queue, where it waits until it is removed or bridged to another leg. Queue behavior is configured through the request body.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   queueName: string,
     *   clientState?: string,
     *   commandID?: string,
     *   keepAfterHangup?: bool,
     *   maxSize?: int,
     *   maxWaitTimeSecs?: int,
     * }|ActionEnqueueParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionEnqueueResponse>
     *
     * @throws APIException
     */
    public function enqueue(
        string $callControlID,
        array|ActionEnqueueParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionEnqueueParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/enqueue', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionEnqueueResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   gatherID?: string,
     *   initialTimeoutMillis?: int,
     *   interDigitTimeoutMillis?: int,
     *   maximumDigits?: int,
     *   minimumDigits?: int,
     *   terminatingDigit?: string,
     *   timeoutMillis?: int,
     *   validDigits?: string,
     * }|ActionGatherParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionGatherResponse>
     *
     * @throws APIException
     */
    public function gather(
        string $callControlID,
        array|ActionGatherParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionGatherParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/gather', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionGatherResponse::class,
        );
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
     * @param array{
     *   parameters: array<string,mixed>,
     *   assistant?: Assistant|AssistantShape,
     *   clientState?: string,
     *   commandID?: string,
     *   gatherEndedSpeech?: string,
     *   greeting?: string,
     *   interruptionSettings?: InterruptionSettings|InterruptionSettingsShape,
     *   language?: value-of<GoogleTranscriptionLanguage>,
     *   messageHistory?: list<MessageHistory|MessageHistoryShape>,
     *   pronunciationDictID?: string,
     *   sendMessageHistoryUpdates?: bool,
     *   sendPartialResults?: bool,
     *   timeoutMillis?: int,
     *   transcription?: TranscriptionConfig|TranscriptionConfigShape,
     *   userResponseTimeoutMs?: int,
     *   voice?: string,
     *   voiceSettings?: VoiceSettingsShape,
     * }|ActionGatherUsingAIParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionGatherUsingAIResponse>
     *
     * @throws APIException
     */
    public function gatherUsingAI(
        string $callControlID,
        array|ActionGatherUsingAIParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionGatherUsingAIParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/gather_using_ai', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionGatherUsingAIResponse::class,
        );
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
     * @param array{
     *   audioURL?: string,
     *   clientState?: string,
     *   commandID?: string,
     *   interDigitTimeoutMillis?: int,
     *   invalidAudioURL?: string,
     *   invalidMediaName?: string,
     *   maximumDigits?: int,
     *   maximumTries?: int,
     *   mediaName?: string,
     *   minimumDigits?: int,
     *   terminatingDigit?: string,
     *   timeoutMillis?: int,
     *   validDigits?: string,
     * }|ActionGatherUsingAudioParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionGatherUsingAudioResponse>
     *
     * @throws APIException
     */
    public function gatherUsingAudio(
        string $callControlID,
        array|ActionGatherUsingAudioParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionGatherUsingAudioParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/gather_using_audio', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionGatherUsingAudioResponse::class,
        );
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
     * @param array{
     *   payload: string,
     *   voice: string,
     *   clientState?: string,
     *   commandID?: string,
     *   interDigitTimeoutMillis?: int,
     *   invalidPayload?: string,
     *   language?: value-of<Language>,
     *   maximumDigits?: int,
     *   maximumTries?: int,
     *   minimumDigits?: int,
     *   payloadType?: PayloadType|value-of<PayloadType>,
     *   serviceLevel?: ServiceLevel|value-of<ServiceLevel>,
     *   terminatingDigit?: string,
     *   timeoutMillis?: int,
     *   validDigits?: string,
     *   voiceSettings?: VoiceSettingsShape1,
     * }|ActionGatherUsingSpeakParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionGatherUsingSpeakResponse>
     *
     * @throws APIException
     */
    public function gatherUsingSpeak(
        string $callControlID,
        array|ActionGatherUsingSpeakParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionGatherUsingSpeakParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/gather_using_speak', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionGatherUsingSpeakResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   customHeaders?: list<CustomSipHeader|CustomSipHeaderShape>,
     *   reason?: string,
     * }|ActionHangupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionHangupResponse>
     *
     * @throws APIException
     */
    public function hangup(
        string $callControlID,
        array|ActionHangupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionHangupParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/hangup', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionHangupResponse::class,
        );
    }

    /**
     * @api
     *
     * Add a participant to an existing AI assistant conversation. Use this command to bring an additional call leg into a running AI conversation.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   conversationID: string,
     *   participant: AIAssistantJoinParticipant|AIAssistantJoinParticipantShape,
     *   clientState?: string,
     *   commandID?: string,
     * }|ActionJoinAIAssistantParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionJoinAIAssistantResponse>
     *
     * @throws APIException
     */
    public function joinAIAssistant(
        string $callControlID,
        array|ActionJoinAIAssistantParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionJoinAIAssistantParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/ai_assistant_join', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionJoinAIAssistantResponse::class,
        );
    }

    /**
     * @api
     *
     * Removes the call from the queue it is currently waiting in. The call remains active and can be directed with further call commands.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionLeaveQueueParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionLeaveQueueResponse>
     *
     * @throws APIException
     */
    public function leaveQueue(
        string $callControlID,
        array|ActionLeaveQueueParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionLeaveQueueParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/leave_queue', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionLeaveQueueResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string, recordingID?: string
     * }|ActionPauseRecordingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionPauseRecordingResponse>
     *
     * @throws APIException
     */
    public function pauseRecording(
        string $callControlID,
        array|ActionPauseRecordingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionPauseRecordingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/record_pause', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionPauseRecordingResponse::class,
        );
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
     * @param array{
     *   amount?: float,
     *   clientState?: string,
     *   commandID?: string,
     *   connectorName?: string,
     *   currency?: string,
     *   description?: string,
     *   interDigitTimeoutMillis?: int,
     *   language?: string,
     *   maxAttempts?: int,
     *   metadata?: array<string,mixed>,
     *   minPostalCodeLength?: int,
     *   parameters?: array<string,mixed>,
     *   paymentMethod?: PaymentMethod|value-of<PaymentMethod>,
     *   paymentToken?: string,
     *   postalCode?: PostalCodeShape,
     *   prompts?: Prompts|PromptsShape,
     *   serviceLevel?: string,
     *   timeoutMillis?: int,
     *   transactionType?: TransactionType|value-of<TransactionType>,
     *   validCardTypes?: list<ValidCardType|value-of<ValidCardType>>,
     *   voice?: string,
     *   voiceSettings?: VoiceSettings|VoiceSettingsShape2,
     * }|ActionPayParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionPayResponse>
     *
     * @throws APIException
     */
    public function pay(
        string $callControlID,
        array|ActionPayParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionPayParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/pay', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionPayResponse::class,
        );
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
     * @param array{
     *   sipAddress: string,
     *   clientState?: string,
     *   commandID?: string,
     *   customHeaders?: list<CustomSipHeader|CustomSipHeaderShape>,
     *   sipAuthPassword?: string,
     *   sipAuthUsername?: string,
     *   sipHeaders?: list<SipHeader|SipHeaderShape>,
     * }|ActionReferParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionReferResponse>
     *
     * @throws APIException
     */
    public function refer(
        string $callControlID,
        array|ActionReferParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionReferParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/refer', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionReferResponse::class,
        );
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
     * @param array{
     *   cause: Cause|value-of<Cause>, clientState?: string, commandID?: string
     * }|ActionRejectParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionRejectResponse>
     *
     * @throws APIException
     */
    public function reject(
        string $callControlID,
        array|ActionRejectParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionRejectParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/reject', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionRejectResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string, recordingID?: string
     * }|ActionResumeRecordingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionResumeRecordingResponse>
     *
     * @throws APIException
     */
    public function resumeRecording(
        string $callControlID,
        array|ActionResumeRecordingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionResumeRecordingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/record_resume', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionResumeRecordingResponse::class,
        );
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
     * @param array{
     *   digits: string, clientState?: string, commandID?: string, durationMillis?: int
     * }|ActionSendDtmfParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionSendDtmfResponse>
     *
     * @throws APIException
     */
    public function sendDtmf(
        string $callControlID,
        array|ActionSendDtmfParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionSendDtmfParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/send_dtmf', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionSendDtmfResponse::class,
        );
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
     * @param array{
     *   body: string, contentType: string, clientState?: string, commandID?: string
     * }|ActionSendSipInfoParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionSendSipInfoResponse>
     *
     * @throws APIException
     */
    public function sendSipInfo(
        string $callControlID,
        array|ActionSendSipInfoParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionSendSipInfoParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/send_sip_info', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionSendSipInfoResponse::class,
        );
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
     * @param array{
     *   payload: string,
     *   voice: string,
     *   clientState?: string,
     *   commandID?: string,
     *   language?: value-of<ActionSpeakParams\Language>,
     *   loop?: LoopcountShape,
     *   payloadType?: ActionSpeakParams\PayloadType|value-of<ActionSpeakParams\PayloadType>,
     *   serviceLevel?: ActionSpeakParams\ServiceLevel|value-of<ActionSpeakParams\ServiceLevel>,
     *   stop?: string,
     *   targetLegs?: TargetLegs|value-of<TargetLegs>,
     *   voiceSettings?: VoiceSettingsShape3,
     * }|ActionSpeakParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionSpeakResponse>
     *
     * @throws APIException
     */
    public function speak(
        string $callControlID,
        array|ActionSpeakParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionSpeakParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/speak', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionSpeakResponse::class,
        );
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
     * @param array{
     *   assistant?: CallAssistantRequest|CallAssistantRequestShape,
     *   clientState?: string,
     *   commandID?: string,
     *   greeting?: string,
     *   interruptionSettings?: InterruptionSettings|InterruptionSettingsShape,
     *   messageHistory?: list<MessageHistoryShape1>,
     *   participants?: list<AIAssistantJoinParticipant|AIAssistantJoinParticipantShape>,
     *   sendMessageHistoryUpdates?: bool,
     *   transcription?: TranscriptionConfig|TranscriptionConfigShape,
     * }|ActionStartAIAssistantParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartAIAssistantResponse>
     *
     * @throws APIException
     */
    public function startAIAssistant(
        string $callControlID,
        array|ActionStartAIAssistantParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartAIAssistantParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/ai_assistant_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartAIAssistantResponse::class,
        );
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
     * @param array{
     *   assistant?: ActionStartConversationRelayParams\Assistant|AssistantShape1,
     *   clientState?: string,
     *   commandID?: string,
     *   conversationRelayDtmfDetection?: bool,
     *   conversationRelaySettings?: ConversationRelaySettings|ConversationRelaySettingsShape,
     *   conversationRelayURL?: string,
     *   customParameters?: array<string,mixed>,
     *   dtmfDetection?: bool,
     *   events?: list<string>,
     *   greeting?: string,
     *   interruptible?: ConversationRelayInterruptible|value-of<ConversationRelayInterruptible>,
     *   interruptibleGreeting?: ConversationRelayInterruptible|value-of<ConversationRelayInterruptible>,
     *   interruptionSettings?: ConversationRelayInterruptionSettings|ConversationRelayInterruptionSettingsShape,
     *   language?: string,
     *   languages?: list<ConversationRelayLanguage|ConversationRelayLanguageShape>,
     *   provider?: string,
     *   structuredProvider?: array<string,mixed>,
     *   transcription?: array<string,mixed>,
     *   transcriptionEngine?: string|ActionStartConversationRelayParams\TranscriptionEngine|value-of<ActionStartConversationRelayParams\TranscriptionEngine>,
     *   transcriptionEngineConfig?: ConversationRelayTranscriptionEngineConfig|ConversationRelayTranscriptionEngineConfigShape,
     *   ttsProvider?: string,
     *   url?: string,
     *   voice?: string,
     *   voiceSettings?: VoiceSettingsShape4,
     * }|ActionStartConversationRelayParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartConversationRelayResponse>
     *
     * @throws APIException
     */
    public function startConversationRelay(
        string $callControlID,
        array|ActionStartConversationRelayParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartConversationRelayParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/conversation_relay_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartConversationRelayResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   rx?: string,
     *   streamType?: StreamType|value-of<StreamType>,
     *   tx?: string,
     * }|ActionStartForkingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartForkingResponse>
     *
     * @throws APIException
     */
    public function startForking(
        string $callControlID,
        array|ActionStartForkingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartForkingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/fork_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartForkingResponse::class,
        );
    }

    /**
     * @api
     *
     * Start noise suppression on an active call to reduce background noise.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   direction?: Direction|value-of<Direction>,
     *   noiseSuppressionEngine?: value-of<NoiseSuppressionEngine>,
     *   noiseSuppressionEngineConfig?: NoiseSuppressionEngineConfig|NoiseSuppressionEngineConfigShape,
     * }|ActionStartNoiseSuppressionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartNoiseSuppressionResponse>
     *
     * @throws APIException
     */
    public function startNoiseSuppression(
        string $callControlID,
        array|ActionStartNoiseSuppressionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartNoiseSuppressionParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/suppression_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartNoiseSuppressionResponse::class,
        );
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
     * @param array{
     *   audioType?: AudioType|value-of<AudioType>,
     *   audioURL?: string,
     *   cacheAudio?: bool,
     *   clientState?: string,
     *   commandID?: string,
     *   loop?: LoopcountShape,
     *   mediaName?: string,
     *   overlay?: bool,
     *   playbackContent?: string,
     *   stop?: string,
     *   targetLegs?: string,
     * }|ActionStartPlaybackParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartPlaybackResponse>
     *
     * @throws APIException
     */
    public function startPlayback(
        string $callControlID,
        array|ActionStartPlaybackParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartPlaybackParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/playback_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartPlaybackResponse::class,
        );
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
     * @param array{
     *   channels: Channels|value-of<Channels>,
     *   format: Format|value-of<Format>,
     *   clientState?: string,
     *   commandID?: string,
     *   customFileName?: string,
     *   maxLength?: int,
     *   playBeep?: bool,
     *   recordingTrack?: RecordingTrack|value-of<RecordingTrack>,
     *   redaction?: list<Redaction|value-of<Redaction>>,
     *   timeoutSecs?: int,
     *   transcription?: bool,
     *   transcriptionEngine?: value-of<TranscriptionEngine>,
     *   transcriptionLanguage?: value-of<TranscriptionLanguage>,
     *   transcriptionMaxSpeakerCount?: int,
     *   transcriptionMinSpeakerCount?: int,
     *   transcriptionProfanityFilter?: bool,
     *   transcriptionSpeakerDiarization?: bool,
     *   trim?: Trim|value-of<Trim>,
     * }|ActionStartRecordingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartRecordingResponse>
     *
     * @throws APIException
     */
    public function startRecording(
        string $callControlID,
        array|ActionStartRecordingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartRecordingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/record_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartRecordingResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   connectorName?: string,
     *   includeMetadataCustomHeaders?: bool,
     *   secure?: bool,
     *   sessionTimeoutSecs?: int,
     *   sipTransport?: SipTransport|value-of<SipTransport>,
     *   siprecTrack?: SiprecTrack|value-of<SiprecTrack>,
     * }|ActionStartSiprecParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartSiprecResponse>
     *
     * @throws APIException
     */
    public function startSiprec(
        string $callControlID,
        array|ActionStartSiprecParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartSiprecParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/siprec_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartSiprecResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   customParameters?: list<CustomParameter|CustomParameterShape>,
     *   dialogflowConfig?: DialogflowConfig|DialogflowConfigShape,
     *   enableDialogflow?: bool,
     *   enableReconnect?: bool,
     *   streamAuthToken?: string,
     *   streamBidirectionalCodec?: StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>,
     *   streamBidirectionalMode?: StreamBidirectionalMode|value-of<StreamBidirectionalMode>,
     *   streamBidirectionalSamplingRate?: StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate>,
     *   streamBidirectionalTargetLegs?: StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs>,
     *   streamCodec?: StreamCodec|value-of<StreamCodec>,
     *   streamTrack?: ActionStartStreamingParams\StreamTrack|value-of<ActionStartStreamingParams\StreamTrack>,
     *   streamURL?: string,
     * }|ActionStartStreamingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartStreamingResponse>
     *
     * @throws APIException
     */
    public function startStreaming(
        string $callControlID,
        array|ActionStartStreamingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartStreamingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/streaming_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartStreamingResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   transcriptionEngine?: string|ActionStartTranscriptionParams\TranscriptionEngine|value-of<ActionStartTranscriptionParams\TranscriptionEngine>,
     *   transcriptionEngineConfig?: TranscriptionEngineConfigShape,
     *   transcriptionTracks?: string,
     * }|ActionStartTranscriptionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStartTranscriptionResponse>
     *
     * @throws APIException
     */
    public function startTranscription(
        string $callControlID,
        array|ActionStartTranscriptionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStartTranscriptionParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/transcription_start', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStartTranscriptionResponse::class,
        );
    }

    /**
     * @api
     *
     * Stops the AI assistant currently engaged on the call. The call remains active and can continue with other call control commands.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionStopAIAssistantParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopAIAssistantResponse>
     *
     * @throws APIException
     */
    public function stopAIAssistant(
        string $callControlID,
        array|ActionStopAIAssistantParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopAIAssistantParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/ai_assistant_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopAIAssistantResponse::class,
        );
    }

    /**
     * @api
     *
     * Stop the active Conversation Relay session on a call.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionStopConversationRelayParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopConversationRelayResponse>
     *
     * @throws APIException
     */
    public function stopConversationRelay(
        string $callControlID,
        array|ActionStopConversationRelayParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopConversationRelayParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/conversation_relay_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopConversationRelayResponse::class,
        );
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
     * @param array{
     *   clientState?: string,
     *   commandID?: string,
     *   streamType?: ActionStopForkingParams\StreamType|value-of<ActionStopForkingParams\StreamType>,
     * }|ActionStopForkingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopForkingResponse>
     *
     * @throws APIException
     */
    public function stopForking(
        string $callControlID,
        array|ActionStopForkingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopForkingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/fork_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopForkingResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionStopGatherParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopGatherResponse>
     *
     * @throws APIException
     */
    public function stopGather(
        string $callControlID,
        array|ActionStopGatherParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopGatherParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/gather_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopGatherResponse::class,
        );
    }

    /**
     * @api
     *
     * Stop noise suppression previously started on an active call.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionStopNoiseSuppressionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopNoiseSuppressionResponse>
     *
     * @throws APIException
     */
    public function stopNoiseSuppression(
        string $callControlID,
        array|ActionStopNoiseSuppressionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopNoiseSuppressionParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/suppression_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopNoiseSuppressionResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string, overlay?: bool, stop?: string
     * }|ActionStopPlaybackParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopPlaybackResponse>
     *
     * @throws APIException
     */
    public function stopPlayback(
        string $callControlID,
        array|ActionStopPlaybackParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopPlaybackParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/playback_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopPlaybackResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string, recordingID?: string
     * }|ActionStopRecordingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopRecordingResponse>
     *
     * @throws APIException
     */
    public function stopRecording(
        string $callControlID,
        array|ActionStopRecordingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopRecordingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/record_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopRecordingResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionStopSiprecParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopSiprecResponse>
     *
     * @throws APIException
     */
    public function stopSiprec(
        string $callControlID,
        array|ActionStopSiprecParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopSiprecParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/siprec_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopSiprecResponse::class,
        );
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
     * @param array{
     *   clientState?: string, commandID?: string, streamID?: string
     * }|ActionStopStreamingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopStreamingResponse>
     *
     * @throws APIException
     */
    public function stopStreaming(
        string $callControlID,
        array|ActionStopStreamingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopStreamingParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/streaming_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopStreamingResponse::class,
        );
    }

    /**
     * @api
     *
     * Stops real-time transcription on the call. Transcription webhooks cease once the command takes effect; the call itself is unaffected.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{
     *   clientState?: string, commandID?: string
     * }|ActionStopTranscriptionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionStopTranscriptionResponse>
     *
     * @throws APIException
     */
    public function stopTranscription(
        string $callControlID,
        array|ActionStopTranscriptionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionStopTranscriptionParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/transcription_stop', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionStopTranscriptionResponse::class,
        );
    }

    /**
     * @api
     *
     * Switch the supervisor role for a bridged call. This allows switching between different supervisor modes during an active call
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{role: Role|value-of<Role>}|ActionSwitchSupervisorRoleParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionSwitchSupervisorRoleResponse>
     *
     * @throws APIException
     */
    public function switchSupervisorRole(
        string $callControlID,
        array|ActionSwitchSupervisorRoleParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionSwitchSupervisorRoleParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/switch_supervisor_role', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionSwitchSupervisorRoleResponse::class,
        );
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
     * @param array{
     *   to: string,
     *   answeringMachineDetection?: value-of<AnsweringMachineDetection>,
     *   answeringMachineDetectionConfig?: AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape,
     *   audioURL?: string,
     *   clientState?: string,
     *   commandID?: string,
     *   customHeaders?: list<CustomSipHeader|CustomSipHeaderShape>,
     *   diversion?: string,
     *   earlyMedia?: bool,
     *   from?: string,
     *   fromDisplayName?: string,
     *   mediaEncryption?: MediaEncryption|value-of<MediaEncryption>,
     *   mediaName?: string,
     *   muteDtmf?: ActionTransferParams\MuteDtmf|value-of<ActionTransferParams\MuteDtmf>,
     *   parkAfterUnbridge?: ActionTransferParams\ParkAfterUnbridge|value-of<ActionTransferParams\ParkAfterUnbridge>,
     *   preferredCodecs?: string,
     *   privacy?: Privacy|value-of<Privacy>,
     *   record?: ActionTransferParams\Record|value-of<ActionTransferParams\Record>,
     *   recordChannels?: ActionTransferParams\RecordChannels|value-of<ActionTransferParams\RecordChannels>,
     *   recordCustomFileName?: string,
     *   recordFormat?: ActionTransferParams\RecordFormat|value-of<ActionTransferParams\RecordFormat>,
     *   recordMaxLength?: int,
     *   recordRedaction?: list<ActionTransferParams\RecordRedaction|value-of<ActionTransferParams\RecordRedaction>>,
     *   recordTimeoutSecs?: int,
     *   recordTrack?: ActionTransferParams\RecordTrack|value-of<ActionTransferParams\RecordTrack>,
     *   recordTrim?: ActionTransferParams\RecordTrim|value-of<ActionTransferParams\RecordTrim>,
     *   sendDigitsOnAnswer?: string,
     *   sipAuthPassword?: string,
     *   sipAuthUsername?: string,
     *   sipHeaders?: list<SipHeader|SipHeaderShape>,
     *   sipRegion?: SipRegion|value-of<SipRegion>,
     *   sipTransportProtocol?: SipTransportProtocol|value-of<SipTransportProtocol>,
     *   soundModifications?: SoundModifications|SoundModificationsShape,
     *   targetLegClientState?: string,
     *   timeLimitSecs?: int,
     *   timeoutSecs?: int,
     *   webhookRetriesPolicies?: array<string,ActionTransferParams\WebhookRetriesPolicy|WebhookRetriesPolicyShape1>,
     *   webhookURL?: string,
     *   webhookURLMethod?: ActionTransferParams\WebhookURLMethod|value-of<ActionTransferParams\WebhookURLMethod>,
     *   webhookURLs?: array<string,list<string>>,
     *   webhookURLsMethod?: ActionTransferParams\WebhookURLsMethod|value-of<ActionTransferParams\WebhookURLsMethod>,
     * }|ActionTransferParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionTransferResponse>
     *
     * @throws APIException
     */
    public function transfer(
        string $callControlID,
        array|ActionTransferParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionTransferParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['calls/%1$s/actions/transfer', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionTransferResponse::class,
        );
    }

    /**
     * @api
     *
     * Updates the client state associated with the call. Client state is an opaque value echoed back in subsequent webhooks for the call, letting you correlate events with your application's state.
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param array{clientState: string}|ActionUpdateClientStateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ActionUpdateClientStateResponse>
     *
     * @throws APIException
     */
    public function updateClientState(
        string $callControlID,
        array|ActionUpdateClientStateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ActionUpdateClientStateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['calls/%1$s/actions/client_state_update', $callControlID],
            body: (object) $parsed,
            options: $options,
            convert: ActionUpdateClientStateResponse::class,
        );
    }
}
