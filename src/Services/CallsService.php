<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Calls\Actions\TranscriptionStartRequest;
use Telnyx\Calls\CallAssistantRequest;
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
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\CallsContract;
use Telnyx\Services\Calls\ActionsService;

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
final class CallsService implements CallsContract
{
    /**
     * @api
     */
    public CallsRawService $raw;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CallsRawService($client);
        $this->actions = new ActionsService($client);
    }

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
     * @param string $connectionID the ID of the Call Control App (formerly ID of the connection) to be used when dialing the destination
     * @param string $from The `from` number to be used as the caller id presented to the destination (`to` number). The number should be in +E164 format.
     * @param ToShape $to The DID or SIP URI to dial out to. Multiple DID or SIP URIs can be provided using an array of strings. For SIP URI destinations, append `;secure=true` or `;secure=srtp` to enable SRTP media encryption for that endpoint, or `;secure=dtls` to enable DTLS media encryption for that endpoint. If `media_encryption` is set to `SRTP` or `DTLS`, it takes precedence over any per-endpoint `secure` URI parameter. For a single string destination, you may append a comma followed by DTMF digits (e.g. `+18004247767,200`) to play those digits as DTMF once the called party answers — equivalent to setting `send_digits_on_answer` separately. If both are present, the explicit `send_digits_on_answer` parameter takes precedence. This shorthand is not supported when `to` is an array.
     * @param AnsweringMachineDetection|value-of<AnsweringMachineDetection> $answeringMachineDetection Enables Answering Machine Detection. Telnyx offers Premium and Standard detections. With Premium detection, when a call is answered, Telnyx runs real-time detection and sends a `call.machine.premium.detection.ended` webhook with one of the following results: `human_residence`, `human_business`, `machine`, `silence` or `fax_detected`. If we detect a beep, we also send a `call.machine.premium.greeting.ended` webhook with the result of `beep_detected`. If we detect a beep before `call.machine.premium.detection.ended` we only send `call.machine.premium.greeting.ended`, and if we detect a beep after `call.machine.premium.detection.ended`, we send both webhooks. With Standard detection, when a call is answered, Telnyx runs real-time detection to determine if it was picked up by a human or a machine and sends an `call.machine.detection.ended` webhook with the analysis result. If `greeting_end` or `detect_words` is used and a `machine` is detected, you will receive another `call.machine.greeting.ended` webhook when the answering machine greeting ends with a beep or silence. If `detect_beep` is used, you will only receive `call.machine.greeting.ended` if a beep is detected. If `answering_machine_detection` is set to `premium_ios_call_screening_detection`, Premium AMD runs with iOS Call Screening support: after an initial `machine` result, Telnyx listens for the iOS call-screening prompt to end or for an Apple Call Screening tone, sends `call.machine.premium.greeting.ended` with `result=prompt_ended` or `call.machine.premium.call_screening.detected` with `result=screening` respectively. When the Apple Call Screening tone is detected, Premium AMD is restarted on the screened call and a `call.machine.premium.detection.ended` webhook with the post-screening classification follows.
     * @param AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape $answeringMachineDetectionConfig Optional configuration parameters to modify 'answering_machine_detection' performance. Only `total_analysis_time_millis` and `greeting_duration_millis` parameters are applicable when `premium` is selected as answering_machine_detection. `prompt_end_timeout_millis` is additionally applicable when `premium_ios_call_screening_detection` is selected.
     * @param CallAssistantRequest|CallAssistantRequestShape $assistant AI Assistant configuration and per-call overrides. All fields except `id` are optional. Omitted assistant fields use the stored configuration. Supplied `voice_settings` and `transcription` objects replace their stored objects rather than merging individual settings; include every setting you want to retain. `dynamic_variables` are merged, with request values taking precedence.
     * @param string $audioURL The URL of a file to be played back to the callee when the call is answered. The URL can point to either a WAV or MP3 file. media_name and audio_url cannot be used together in one request.
     * @param string $billingGroupID Use this field to set the Billing Group ID for the call. Must be a valid and existing Billing Group ID.
     * @param bool $bridgeIntent Indicates the intent to bridge this call with the call specified in link_to. When bridge_intent is true, link_to becomes required and the from number will be overwritten by the from number from the linked call.
     * @param bool $bridgeOnAnswer Whether to automatically bridge answered call to the call specified in link_to. When bridge_on_answer is true, link_to becomes required.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore others Dial commands with the same `command_id`.
     * @param ConferenceConfig|ConferenceConfigShape $conferenceConfig optional configuration parameters to dial new participant into a conference
     * @param ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape $conversationRelayConfig Starts a Conversation Relay session automatically when the answered/dialed call is answered. This embedded shape is supported on `answer` and `dial`. It uses public field names (`url`, `dtmf_detection`, `greeting`, `voice`, `language`, etc.) and maps them to the underlying Conversation Relay action. `client_state`, `tts_language`, and `transcription_language` inside this object are ignored; use the parent command's `client_state` and `command_id` fields instead.
     * @param list<CustomSipHeader|CustomSipHeaderShape> $customHeaders custom headers to be added to the SIP INVITE
     * @param DeepfakeDetection|DeepfakeDetectionShape $deepfakeDetection Enables deepfake detection on the call. When enabled, audio from the remote party is streamed to a detection service that analyzes whether the voice is AI-generated. Results are delivered via the `call.deepfake_detection.result` webhook.
     * @param DialogflowConfig|DialogflowConfigShape $dialogflowConfig
     * @param string $diversion The `to` number of an active inbound call, in +E164 format. Telnyx checks whether there is currently an active inbound call where `to` matches this `diversion` value and `from` matches the `from` number supplied for this request. If such a call exists, the `from` number is treated as verified (since it is already on an active inbound call to you) and can be used as the caller id for this outbound call.
     * @param bool $enableDialogflow Enables Dialogflow for the current call. The default value is false.
     * @param bool $enableReconnect Whether Telnyx reconnects to `stream_url` when the WebSocket connection drops unexpectedly. A reconnect uses the same `stream_url`, including its query string, and the same authentication token. Telnyx currently makes up to 4 connection attempts per disconnect, over several seconds. If the connection can't be restored, Telnyx sends a `streaming.failed` webhook and the call continues. When `false`, a disconnect ends the stream; if streaming had already started, Telnyx sends `streaming.stopped` instead of `streaming.failed`. See [Reconnects](https://developers.telnyx.com/docs/voice/programmable-voice/media-streaming#reconnects).
     * @param string $fromDisplayName The `from_display_name` string to be used as the caller id name (SIP From Display Name) presented to the destination (`to` number). The string should have a maximum of 128 characters, containing only letters, numbers, spaces, and -_~!.+ special characters. If ommited, the display name will be the same as the number in the `from` field.
     * @param string $linkTo Use another call's control id for sharing the same call session id
     * @param MediaEncryption|value-of<MediaEncryption> $mediaEncryption Defines whether media should be encrypted on the call. For SIP URI destinations, media encryption can also be requested per endpoint with the `secure` URI parameter: `;secure=true` or `;secure=srtp` enables SRTP, and `;secure=dtls` enables DTLS. This parameter, when set to `SRTP` or `DTLS`, takes precedence over the per-endpoint `secure` value.
     * @param string $mediaName The media_name of a file to be played back to the callee when the call is answered. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param ParkAfterUnbridge|value-of<ParkAfterUnbridge> $parkAfterUnbridge If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg. When park_after_unbridge is set, link_to becomes required.
     * @param string $preferredCodecs the list of comma-separated codecs in a preferred order for the forked media to be received
     * @param bool $preventDoubleBridge Prevents bridging and hangs up the call if the target is already bridged. Disabled by default.
     * @param Privacy|value-of<Privacy> $privacy Indicates the privacy level to be used for the call. When set to `id`, caller ID information (name and number) will be hidden from the called party. When set to `none` or omitted, caller ID will be shown normally.
     * @param Record|value-of<Record> $record Start recording automatically after an event. Disabled by default.
     * @param RecordChannels|value-of<RecordChannels> $recordChannels defines which channel should be recorded ('single' or 'dual') when `record` is specified
     * @param string $recordCustomFileName The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     * @param RecordFormat|value-of<RecordFormat> $recordFormat defines the format of the recording ('wav' or 'mp3') when `record` is specified
     * @param int $recordMaxLength Defines the maximum length for the recording in seconds when `record` is specified. The minimum value is 0. The maximum value is 43200. The default value is 0 (infinite).
     * @param list<RecordRedaction|value-of<RecordRedaction>> $recordRedaction Applies to the recording started with `record`. Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     * @param int $recordTimeoutSecs The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected when `record` is specified. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     * @param RecordTrack|value-of<RecordTrack> $recordTrack The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     * @param RecordTrim|value-of<RecordTrim> $recordTrim when set to `trim-silence`, silence will be removed from the beginning and end of the recording
     * @param bool $retryOnTimeout Whether to keep trying the remaining routing paths (e.g. alternate providers/gateways) for the same destination after `timeout_secs` is reached for the current attempt. When set to `false`, reaching `timeout_secs` aborts the entire dial attempt and the `call.hangup` webhook reports a `hangup_cause` of `no_answer` instead of `timeout`.
     * @param bool $routeToMobile When set to true, routes the call directly to the mobile device associated with the destination Telnyx Mobile number, bypassing Inbound Calls Interception configured in the Telnyx Portal under Mobile Numbers → select the number → Voice → Call Interception. Use this when transferring an intercepted call to the mobile device to prevent the call from being intercepted again. Defaults to false.
     * @param string $sendDigitsOnAnswer DTMF digits to send automatically after the called party answers. Useful for reaching an extension behind an IVR (e.g. `"200"` to dial extension 200 once the called party picks up). Allowed characters: `0-9`, `A-D`, `w` (0.5s pause), `W` (1s pause), `*`, `#`. Maximum 64 characters. When omitted, no automatic DTMF is sent. May also be supplied inline by appending `,<digits>` to `to` (e.g. `to=+18004247767,200`); if both forms are present, this explicit field takes precedence.
     * @param bool $sendSilenceWhenIdle generate silence RTP packets when no transmission available
     * @param string $sipAuthPassword SIP Authentication password used for SIP challenges
     * @param string $sipAuthUsername SIP Authentication username used for SIP challenges
     * @param list<SipHeader|SipHeaderShape> $sipHeaders SIP headers to be added to the SIP INVITE request. Currently only User-to-User header is supported.
     * @param SipRegion|value-of<SipRegion> $sipRegion defines the SIP region to be used for the call
     * @param SipTransportProtocol|value-of<SipTransportProtocol> $sipTransportProtocol defines SIP transport protocol to be used on the call
     * @param SoundModifications|SoundModificationsShape $soundModifications use this field to modify sound effects, for example adjust the pitch
     * @param string $streamAuthToken An authentication token to be sent as part of the WebSocket connection when using streaming. Maximum length is 4000 characters.
     * @param StreamBidirectionalCodec|value-of<StreamBidirectionalCodec> $streamBidirectionalCodec Indicates codec for bidirectional streaming RTP payloads. Used only with stream_bidirectional_mode=rtp. Case sensitive.
     * @param StreamBidirectionalMode|value-of<StreamBidirectionalMode> $streamBidirectionalMode configures method of bidirectional streaming (mp3, rtp)
     * @param StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate> $streamBidirectionalSamplingRate audio sampling rate
     * @param StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs> $streamBidirectionalTargetLegs specifies which call legs should receive the bidirectional stream audio
     * @param StreamCodec|value-of<StreamCodec> $streamCodec Specifies the codec to be used for the streamed audio. When set to 'default' or when transcoding is not possible, the codec from the call will be used.
     * @param bool $streamEstablishBeforeCallOriginate Establish websocket connection before dialing the destination. This is useful for cases where the websocket connection takes a long time to establish.
     * @param StreamTrack|value-of<StreamTrack> $streamTrack specifies which track should be streamed
     * @param string $streamURL the destination WebSocket address where the stream is going to be delivered
     * @param string $superviseCallControlID the call leg which will be supervised by the new call
     * @param SupervisorRole|value-of<SupervisorRole> $supervisorRole The role of the supervisor call. 'barge' means that supervisor call hears and is being heard by both ends of the call (caller & callee). 'whisper' means that only supervised_call_control_id hears supervisor but supervisor can hear everything. 'monitor' means that nobody can hear supervisor call, but supervisor can hear everything on the call.
     * @param int $timeLimitSecs Sets the maximum duration of a Call Control Leg in seconds. If the time limit is reached, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `time_limit` will be sent. For example, by setting a time limit of 120 seconds, a Call Leg will be automatically terminated two minutes after being answered. The default time limit is 14,400 seconds (4 hours). The maximum allowed call length is 43,200 seconds (12 hours).
     * @param int $timeoutSecs The number of seconds that Telnyx will wait for the call to be answered by the destination to which it is being called. If the timeout is reached before an answer is received, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `timeout` will be sent. Minimum value is 5 seconds. Maximum value is 600 seconds.
     * @param bool $transcription Enable transcription upon call answer. The default value is false.
     * @param TranscriptionStartRequest|TranscriptionStartRequestShape $transcriptionConfig
     * @param array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape> $webhookRetriesPolicies A map of event types to retry policies. Each retry policy contains an array of `retries_ms` specifying the delays between retry attempts in milliseconds. Maximum 5 retries, total delay cannot exceed 60 seconds.
     * @param string $webhookURL use this field to override the URL for which Telnyx will send subsequent webhooks to for this call
     * @param WebhookURLMethod|value-of<WebhookURLMethod> $webhookURLMethod HTTP request type used for `webhook_url`
     * @param array<string,list<string>> $webhookURLs A map of event types to arrays of webhook URLs. When an event of the specified type occurs, the webhook URLs associated with that event type will be called instead of the default webhook URL. Events not mapped here will use the default webhook URL.
     * @param WebhookURLsMethod|value-of<WebhookURLsMethod> $webhookURLsMethod HTTP request method to invoke `webhook_urls`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function dial(
        string $connectionID,
        string $from,
        string|array $to,
        AnsweringMachineDetection|string $answeringMachineDetection = 'disabled',
        AnsweringMachineDetectionConfig|array|null $answeringMachineDetectionConfig = null,
        CallAssistantRequest|array|null $assistant = null,
        ?string $audioURL = null,
        ?string $billingGroupID = null,
        bool $bridgeIntent = false,
        bool $bridgeOnAnswer = false,
        ?string $clientState = null,
        ?string $commandID = null,
        ConferenceConfig|array|null $conferenceConfig = null,
        ConversationRelayEmbeddedConfig|array|null $conversationRelayConfig = null,
        ?array $customHeaders = null,
        DeepfakeDetection|array|null $deepfakeDetection = null,
        DialogflowConfig|array|null $dialogflowConfig = null,
        ?string $diversion = null,
        bool $enableDialogflow = false,
        bool $enableReconnect = true,
        ?string $fromDisplayName = null,
        ?string $linkTo = null,
        MediaEncryption|string $mediaEncryption = 'disabled',
        ?string $mediaName = null,
        ParkAfterUnbridge|string|null $parkAfterUnbridge = null,
        ?string $preferredCodecs = null,
        bool $preventDoubleBridge = false,
        Privacy|string|null $privacy = null,
        Record|string|null $record = null,
        RecordChannels|string $recordChannels = 'dual',
        ?string $recordCustomFileName = null,
        RecordFormat|string $recordFormat = 'mp3',
        int $recordMaxLength = 0,
        ?array $recordRedaction = null,
        int $recordTimeoutSecs = 0,
        RecordTrack|string $recordTrack = 'both',
        RecordTrim|string|null $recordTrim = null,
        bool $retryOnTimeout = true,
        bool $routeToMobile = false,
        ?string $sendDigitsOnAnswer = null,
        bool $sendSilenceWhenIdle = false,
        ?string $sipAuthPassword = null,
        ?string $sipAuthUsername = null,
        ?array $sipHeaders = null,
        SipRegion|string $sipRegion = 'US',
        SipTransportProtocol|string $sipTransportProtocol = 'UDP',
        SoundModifications|array|null $soundModifications = null,
        ?string $streamAuthToken = null,
        StreamBidirectionalCodec|string $streamBidirectionalCodec = 'PCMU',
        StreamBidirectionalMode|string $streamBidirectionalMode = 'mp3',
        StreamBidirectionalSamplingRate|int $streamBidirectionalSamplingRate = 8000,
        StreamBidirectionalTargetLegs|string $streamBidirectionalTargetLegs = 'self',
        StreamCodec|string $streamCodec = 'default',
        bool $streamEstablishBeforeCallOriginate = false,
        StreamTrack|string $streamTrack = 'inbound_track',
        ?string $streamURL = null,
        ?string $superviseCallControlID = null,
        SupervisorRole|string $supervisorRole = 'barge',
        int $timeLimitSecs = 14400,
        int $timeoutSecs = 30,
        bool $transcription = false,
        TranscriptionStartRequest|array|null $transcriptionConfig = null,
        ?array $webhookRetriesPolicies = null,
        ?string $webhookURL = null,
        WebhookURLMethod|string $webhookURLMethod = 'POST',
        ?array $webhookURLs = null,
        WebhookURLsMethod|string $webhookURLsMethod = 'POST',
        RequestOptions|array|null $requestOptions = null,
    ): CallDialResponse {
        $params = array_filter(
            [
                'connectionID' => $connectionID,
                'from' => $from,
                'to' => $to,
                'answeringMachineDetection' => $answeringMachineDetection,
                'answeringMachineDetectionConfig' => $answeringMachineDetectionConfig ?? Omitted::VALUE,
                'assistant' => $assistant ?? Omitted::VALUE,
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'billingGroupID' => $billingGroupID ?? Omitted::VALUE,
                'bridgeIntent' => $bridgeIntent,
                'bridgeOnAnswer' => $bridgeOnAnswer,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'conferenceConfig' => $conferenceConfig ?? Omitted::VALUE,
                'conversationRelayConfig' => $conversationRelayConfig ?? Omitted::VALUE,
                'customHeaders' => $customHeaders ?? Omitted::VALUE,
                'deepfakeDetection' => $deepfakeDetection ?? Omitted::VALUE,
                'dialogflowConfig' => $dialogflowConfig ?? Omitted::VALUE,
                'diversion' => $diversion ?? Omitted::VALUE,
                'enableDialogflow' => $enableDialogflow,
                'enableReconnect' => $enableReconnect,
                'fromDisplayName' => $fromDisplayName ?? Omitted::VALUE,
                'linkTo' => $linkTo ?? Omitted::VALUE,
                'mediaEncryption' => $mediaEncryption,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'parkAfterUnbridge' => $parkAfterUnbridge ?? Omitted::VALUE,
                'preferredCodecs' => $preferredCodecs ?? Omitted::VALUE,
                'preventDoubleBridge' => $preventDoubleBridge,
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
                'retryOnTimeout' => $retryOnTimeout,
                'routeToMobile' => $routeToMobile,
                'sendDigitsOnAnswer' => $sendDigitsOnAnswer ?? Omitted::VALUE,
                'sendSilenceWhenIdle' => $sendSilenceWhenIdle,
                'sipAuthPassword' => $sipAuthPassword ?? Omitted::VALUE,
                'sipAuthUsername' => $sipAuthUsername ?? Omitted::VALUE,
                'sipHeaders' => $sipHeaders ?? Omitted::VALUE,
                'sipRegion' => $sipRegion,
                'sipTransportProtocol' => $sipTransportProtocol,
                'soundModifications' => $soundModifications ?? Omitted::VALUE,
                'streamAuthToken' => $streamAuthToken ?? Omitted::VALUE,
                'streamBidirectionalCodec' => $streamBidirectionalCodec,
                'streamBidirectionalMode' => $streamBidirectionalMode,
                'streamBidirectionalSamplingRate' => $streamBidirectionalSamplingRate,
                'streamBidirectionalTargetLegs' => $streamBidirectionalTargetLegs,
                'streamCodec' => $streamCodec,
                'streamEstablishBeforeCallOriginate' => $streamEstablishBeforeCallOriginate,
                'streamTrack' => $streamTrack,
                'streamURL' => $streamURL ?? Omitted::VALUE,
                'superviseCallControlID' => $superviseCallControlID ?? Omitted::VALUE,
                'supervisorRole' => $supervisorRole,
                'timeLimitSecs' => $timeLimitSecs,
                'timeoutSecs' => $timeoutSecs,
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
        $response = $this->raw->dial(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the status of a call (data is available 10 minutes after call ended).
     *
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveStatus(
        string $callControlID,
        RequestOptions|array|null $requestOptions = null
    ): CallGetStatusResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveStatus($callControlID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
