<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Calls\Actions\TranscriptionStartRequest;
use Telnyx\Calls\CallAssistantRequest;
use Telnyx\Calls\CallDialParams;
use Telnyx\Calls\CallDialParams\AnsweringMachineDetection;
use Telnyx\Calls\CallDialParams\AnsweringMachineDetectionConfig;
use Telnyx\Calls\CallDialParams\ConferenceConfig;
use Telnyx\Calls\CallDialParams\DeepfakeDetection;
use Telnyx\Calls\CallDialParams\MediaEncryption;
use Telnyx\Calls\CallDialParams\ParkAfterUnbridge;
use Telnyx\Calls\CallDialParams\Privacy;
use Telnyx\Calls\CallDialParams\Record;
use Telnyx\Calls\CallDialParams\RecordChannels;
use Telnyx\Calls\CallDialParams\RecordFormat;
use Telnyx\Calls\CallDialParams\RecordRedaction;
use Telnyx\Calls\CallDialParams\RecordTrack;
use Telnyx\Calls\CallDialParams\RecordTrim;
use Telnyx\Calls\CallDialParams\SipRegion;
use Telnyx\Calls\CallDialParams\SipTransportProtocol;
use Telnyx\Calls\CallDialParams\StreamTrack;
use Telnyx\Calls\CallDialParams\SupervisorRole;
use Telnyx\Calls\CallDialParams\WebhookRetriesPolicy;
use Telnyx\Calls\CallDialParams\WebhookURLMethod;
use Telnyx\Calls\CallDialParams\WebhookURLsMethod;
use Telnyx\Calls\CallDialResponse;
use Telnyx\Calls\CallGetStatusResponse;
use Telnyx\Calls\ConversationRelayEmbeddedConfig;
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
use Telnyx\ServiceContracts\CallsRawContract;

/**
 * @phpstan-import-type ToShape from \Telnyx\Calls\CallDialParams\To
 * @phpstan-import-type AnsweringMachineDetectionConfigShape from \Telnyx\Calls\CallDialParams\AnsweringMachineDetectionConfig
 * @phpstan-import-type CallAssistantRequestShape from \Telnyx\Calls\CallAssistantRequest
 * @phpstan-import-type ConferenceConfigShape from \Telnyx\Calls\CallDialParams\ConferenceConfig
 * @phpstan-import-type ConversationRelayEmbeddedConfigShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig
 * @phpstan-import-type CustomSipHeaderShape from \Telnyx\Calls\CustomSipHeader
 * @phpstan-import-type DeepfakeDetectionShape from \Telnyx\Calls\CallDialParams\DeepfakeDetection
 * @phpstan-import-type DialogflowConfigShape from \Telnyx\Calls\DialogflowConfig
 * @phpstan-import-type SipHeaderShape from \Telnyx\Calls\SipHeader
 * @phpstan-import-type SoundModificationsShape from \Telnyx\Calls\SoundModifications
 * @phpstan-import-type TranscriptionStartRequestShape from \Telnyx\Calls\Actions\TranscriptionStartRequest
 * @phpstan-import-type WebhookRetriesPolicyShape from \Telnyx\Calls\CallDialParams\WebhookRetriesPolicy
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class CallsRawService implements CallsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Dial a number or SIP URI from a given connection. A successful response will include a `call_leg_id` which can be used to correlate the command with subsequent webhooks.
     *
     * Emergency calls are not supported.
     *
     * To place the call with an AI assistant from the start, include `assistant.id` and any per-call overrides in the `assistant` object; Telnyx attempts to warm up the assistant before placing the call and starts it automatically when the called party answers.
     *
     * **Expected Webhooks:**
     *
     * - `call.initiated`
     * - `call.answered` or `call.hangup`
     * - `call.conversation.created` when the requested assistant conversation is created, or `call.conversation.start_failed` when it could not be started after the called party answered
     * - `call.hold` and `call.unhold` if the call is held/unheld
     * - `call.machine.detection.ended` if `answering_machine_detection` was requested
     * - `call.machine.greeting.ended` if `answering_machine_detection` was requested to detect the end of machine greeting
     * - `call.machine.premium.detection.ended` if `answering_machine_detection=premium` was requested
     * - `call.machine.premium.greeting.ended` if `answering_machine_detection=premium` was requested and a beep was detected
     * - `call.machine.premium.call_screening.detected` if `answering_machine_detection=premium_ios_call_screening_detection` was requested and an Apple Call Screening tone was detected
     * - `call.deepfake_detection.result` if `deepfake_detection` was enabled
     * - `call.deepfake_detection.error` if `deepfake_detection` was enabled and an error occurred
     * - `streaming.started`, `streaming.stopped` or `streaming.failed` if `stream_url` was set
     *
     * When the `record` parameter is set to `record-from-answer`, the response will include a `recording_id` field.
     *
     * @param array{
     *   connectionID: string,
     *   from: string,
     *   to: ToShape,
     *   answeringMachineDetection?: value-of<AnsweringMachineDetection>,
     *   answeringMachineDetectionConfig?: AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape,
     *   assistant?: CallAssistantRequest|CallAssistantRequestShape,
     *   audioURL?: string,
     *   billingGroupID?: string,
     *   bridgeIntent?: bool,
     *   bridgeOnAnswer?: bool,
     *   clientState?: string,
     *   commandID?: string,
     *   conferenceConfig?: ConferenceConfig|ConferenceConfigShape,
     *   conversationRelayConfig?: ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape,
     *   customHeaders?: list<CustomSipHeader|CustomSipHeaderShape>,
     *   deepfakeDetection?: DeepfakeDetection|DeepfakeDetectionShape,
     *   dialogflowConfig?: DialogflowConfig|DialogflowConfigShape,
     *   diversion?: string,
     *   enableDialogflow?: bool,
     *   enableReconnect?: bool,
     *   fromDisplayName?: string,
     *   linkTo?: string,
     *   mediaEncryption?: MediaEncryption|value-of<MediaEncryption>,
     *   mediaName?: string,
     *   parkAfterUnbridge?: ParkAfterUnbridge|value-of<ParkAfterUnbridge>,
     *   preferredCodecs?: string,
     *   preventDoubleBridge?: bool,
     *   privacy?: Privacy|value-of<Privacy>,
     *   record?: Record|value-of<Record>,
     *   recordChannels?: RecordChannels|value-of<RecordChannels>,
     *   recordCustomFileName?: string,
     *   recordFormat?: RecordFormat|value-of<RecordFormat>,
     *   recordMaxLength?: int,
     *   recordRedaction?: list<RecordRedaction|value-of<RecordRedaction>>,
     *   recordTimeoutSecs?: int,
     *   recordTrack?: RecordTrack|value-of<RecordTrack>,
     *   recordTrim?: RecordTrim|value-of<RecordTrim>,
     *   retryOnTimeout?: bool,
     *   routeToMobile?: bool,
     *   sendDigitsOnAnswer?: string,
     *   sendSilenceWhenIdle?: bool,
     *   sipAuthPassword?: string,
     *   sipAuthUsername?: string,
     *   sipHeaders?: list<SipHeader|SipHeaderShape>,
     *   sipRegion?: SipRegion|value-of<SipRegion>,
     *   sipTransportProtocol?: SipTransportProtocol|value-of<SipTransportProtocol>,
     *   soundModifications?: SoundModifications|SoundModificationsShape,
     *   streamAuthToken?: string,
     *   streamBidirectionalCodec?: StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>,
     *   streamBidirectionalMode?: StreamBidirectionalMode|value-of<StreamBidirectionalMode>,
     *   streamBidirectionalSamplingRate?: StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate>,
     *   streamBidirectionalTargetLegs?: StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs>,
     *   streamCodec?: StreamCodec|value-of<StreamCodec>,
     *   streamEstablishBeforeCallOriginate?: bool,
     *   streamTrack?: StreamTrack|value-of<StreamTrack>,
     *   streamURL?: string,
     *   superviseCallControlID?: string,
     *   supervisorRole?: SupervisorRole|value-of<SupervisorRole>,
     *   timeLimitSecs?: int,
     *   timeoutSecs?: int,
     *   transcription?: bool,
     *   transcriptionConfig?: TranscriptionStartRequest|TranscriptionStartRequestShape,
     *   webhookRetriesPolicies?: array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape>,
     *   webhookURL?: string,
     *   webhookURLMethod?: WebhookURLMethod|value-of<WebhookURLMethod>,
     *   webhookURLs?: array<string,list<string>>,
     *   webhookURLsMethod?: WebhookURLsMethod|value-of<WebhookURLsMethod>,
     * }|CallDialParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CallDialResponse>
     *
     * @throws APIException
     */
    public function dial(
        array|CallDialParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CallDialParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'calls',
            body: (object) $parsed,
            options: $options,
            convert: CallDialResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns the status of a call (data is available 10 minutes after call ended).
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CallGetStatusResponse>
     *
     * @throws APIException
     */
    public function retrieveStatus(
        string $callControlID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['calls/%1$s', $callControlID],
            options: $requestOptions,
            convert: CallGetStatusResponse::class,
        );
    }
}
