<?php

declare(strict_types=1);

namespace Telnyx\Calls;

use Telnyx\Calls\Actions\TranscriptionStartRequest;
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
use Telnyx\Calls\CallDialParams\To;
use Telnyx\Calls\CallDialParams\WebhookRetriesPolicy;
use Telnyx\Calls\CallDialParams\WebhookURLMethod;
use Telnyx\Calls\CallDialParams\WebhookURLsMethod;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Conversion\ListOf;

/**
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
 * @see Telnyx\Services\CallsService::dial()
 *
 * @phpstan-import-type ToVariants from \Telnyx\Calls\CallDialParams\To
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
 *
 * @phpstan-type CallDialParamsShape = array{
 *   connectionID: string,
 *   from: string,
 *   to: ToShape,
 *   answeringMachineDetection?: null|AnsweringMachineDetection|value-of<AnsweringMachineDetection>,
 *   answeringMachineDetectionConfig?: null|AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape,
 *   assistant?: null|CallAssistantRequest|CallAssistantRequestShape,
 *   audioURL?: string|null,
 *   billingGroupID?: string|null,
 *   bridgeIntent?: bool|null,
 *   bridgeOnAnswer?: bool|null,
 *   clientState?: string|null,
 *   commandID?: string|null,
 *   conferenceConfig?: null|ConferenceConfig|ConferenceConfigShape,
 *   conversationRelayConfig?: null|ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape,
 *   customHeaders?: list<CustomSipHeader|CustomSipHeaderShape>|null,
 *   deepfakeDetection?: null|DeepfakeDetection|DeepfakeDetectionShape,
 *   dialogflowConfig?: null|DialogflowConfig|DialogflowConfigShape,
 *   diversion?: string|null,
 *   enableDialogflow?: bool|null,
 *   enableReconnect?: bool|null,
 *   fromDisplayName?: string|null,
 *   linkTo?: string|null,
 *   mediaEncryption?: null|MediaEncryption|value-of<MediaEncryption>,
 *   mediaName?: string|null,
 *   parkAfterUnbridge?: null|ParkAfterUnbridge|value-of<ParkAfterUnbridge>,
 *   preferredCodecs?: string|null,
 *   preventDoubleBridge?: bool|null,
 *   privacy?: null|Privacy|value-of<Privacy>,
 *   record?: null|Record|value-of<Record>,
 *   recordChannels?: null|RecordChannels|value-of<RecordChannels>,
 *   recordCustomFileName?: string|null,
 *   recordFormat?: null|RecordFormat|value-of<RecordFormat>,
 *   recordMaxLength?: int|null,
 *   recordRedaction?: list<RecordRedaction|value-of<RecordRedaction>>|null,
 *   recordTimeoutSecs?: int|null,
 *   recordTrack?: null|RecordTrack|value-of<RecordTrack>,
 *   recordTrim?: null|RecordTrim|value-of<RecordTrim>,
 *   retryOnTimeout?: bool|null,
 *   routeToMobile?: bool|null,
 *   sendDigitsOnAnswer?: string|null,
 *   sendSilenceWhenIdle?: bool|null,
 *   sipAuthPassword?: string|null,
 *   sipAuthUsername?: string|null,
 *   sipHeaders?: list<SipHeader|SipHeaderShape>|null,
 *   sipRegion?: null|SipRegion|value-of<SipRegion>,
 *   sipTransportProtocol?: null|SipTransportProtocol|value-of<SipTransportProtocol>,
 *   soundModifications?: null|SoundModifications|SoundModificationsShape,
 *   streamAuthToken?: string|null,
 *   streamBidirectionalCodec?: null|StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>,
 *   streamBidirectionalMode?: null|StreamBidirectionalMode|value-of<StreamBidirectionalMode>,
 *   streamBidirectionalSamplingRate?: null|StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate>,
 *   streamBidirectionalTargetLegs?: null|StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs>,
 *   streamCodec?: null|StreamCodec|value-of<StreamCodec>,
 *   streamEstablishBeforeCallOriginate?: bool|null,
 *   streamTrack?: null|StreamTrack|value-of<StreamTrack>,
 *   streamURL?: string|null,
 *   superviseCallControlID?: string|null,
 *   supervisorRole?: null|SupervisorRole|value-of<SupervisorRole>,
 *   timeLimitSecs?: int|null,
 *   timeoutSecs?: int|null,
 *   transcription?: bool|null,
 *   transcriptionConfig?: null|TranscriptionStartRequest|TranscriptionStartRequestShape,
 *   webhookRetriesPolicies?: array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape>|null,
 *   webhookURL?: string|null,
 *   webhookURLMethod?: null|WebhookURLMethod|value-of<WebhookURLMethod>,
 *   webhookURLs?: array<string,list<string>>|null,
 *   webhookURLsMethod?: null|WebhookURLsMethod|value-of<WebhookURLsMethod>,
 * }
 */
final class CallDialParams implements BaseModel
{
    /** @use SdkModel<CallDialParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The ID of the Call Control App (formerly ID of the connection) to be used when dialing the destination.
     */
    #[Required('connection_id')]
    public string $connectionID;

    /**
     * The `from` number to be used as the caller id presented to the destination (`to` number). The number should be in +E164 format.
     */
    #[Required]
    public string $from;

    /**
     * The DID or SIP URI to dial out to. Multiple DID or SIP URIs can be provided using an array of strings. For SIP URI destinations, append `;secure=true` or `;secure=srtp` to enable SRTP media encryption for that endpoint, or `;secure=dtls` to enable DTLS media encryption for that endpoint. If `media_encryption` is set to `SRTP` or `DTLS`, it takes precedence over any per-endpoint `secure` URI parameter. For a single string destination, you may append a comma followed by DTMF digits (e.g. `+18004247767,200`) to play those digits as DTMF once the called party answers — equivalent to setting `send_digits_on_answer` separately. If both are present, the explicit `send_digits_on_answer` parameter takes precedence. This shorthand is not supported when `to` is an array.
     *
     * @var ToVariants $to
     */
    #[Required(union: To::class)]
    public string|array $to;

    /**
     * Enables Answering Machine Detection. Telnyx offers Premium and Standard detections. With Premium detection, when a call is answered, Telnyx runs real-time detection and sends a `call.machine.premium.detection.ended` webhook with one of the following results: `human_residence`, `human_business`, `machine`, `silence` or `fax_detected`. If we detect a beep, we also send a `call.machine.premium.greeting.ended` webhook with the result of `beep_detected`. If we detect a beep before `call.machine.premium.detection.ended` we only send `call.machine.premium.greeting.ended`, and if we detect a beep after `call.machine.premium.detection.ended`, we send both webhooks. With Standard detection, when a call is answered, Telnyx runs real-time detection to determine if it was picked up by a human or a machine and sends an `call.machine.detection.ended` webhook with the analysis result. If `greeting_end` or `detect_words` is used and a `machine` is detected, you will receive another `call.machine.greeting.ended` webhook when the answering machine greeting ends with a beep or silence. If `detect_beep` is used, you will only receive `call.machine.greeting.ended` if a beep is detected. If `answering_machine_detection` is set to `premium_ios_call_screening_detection`, Premium AMD runs with iOS Call Screening support: after an initial `machine` result, Telnyx listens for the iOS call-screening prompt to end or for an Apple Call Screening tone, sends `call.machine.premium.greeting.ended` with `result=prompt_ended` or `call.machine.premium.call_screening.detected` with `result=screening` respectively. When the Apple Call Screening tone is detected, Premium AMD is restarted on the screened call and a `call.machine.premium.detection.ended` webhook with the post-screening classification follows.
     *
     * @var value-of<AnsweringMachineDetection>|null $answeringMachineDetection
     */
    #[Optional(
        'answering_machine_detection',
        enum: AnsweringMachineDetection::class
    )]
    public ?string $answeringMachineDetection;

    /**
     * Optional configuration parameters to modify 'answering_machine_detection' performance. Only `total_analysis_time_millis` and `greeting_duration_millis` parameters are applicable when `premium` is selected as answering_machine_detection. `prompt_end_timeout_millis` is additionally applicable when `premium_ios_call_screening_detection` is selected.
     */
    #[Optional('answering_machine_detection_config')]
    public ?AnsweringMachineDetectionConfig $answeringMachineDetectionConfig;

    /**
     * AI Assistant configuration and per-call overrides. All fields except `id` are optional. Omitted assistant fields use the stored configuration. Supplied `voice_settings` and `transcription` objects replace their stored objects rather than merging individual settings; include every setting you want to retain. `dynamic_variables` are merged, with request values taking precedence.
     */
    #[Optional]
    public ?CallAssistantRequest $assistant;

    /**
     * The URL of a file to be played back to the callee when the call is answered. The URL can point to either a WAV or MP3 file. media_name and audio_url cannot be used together in one request.
     */
    #[Optional('audio_url')]
    public ?string $audioURL;

    /**
     * Use this field to set the Billing Group ID for the call. Must be a valid and existing Billing Group ID.
     */
    #[Optional('billing_group_id')]
    public ?string $billingGroupID;

    /**
     * Indicates the intent to bridge this call with the call specified in link_to. When bridge_intent is true, link_to becomes required and the from number will be overwritten by the from number from the linked call.
     */
    #[Optional('bridge_intent')]
    public ?bool $bridgeIntent;

    /**
     * Whether to automatically bridge answered call to the call specified in link_to. When bridge_on_answer is true, link_to becomes required.
     */
    #[Optional('bridge_on_answer')]
    public ?bool $bridgeOnAnswer;

    /**
     * Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     */
    #[Optional('client_state')]
    public ?string $clientState;

    /**
     * Use this field to avoid duplicate commands. Telnyx will ignore others Dial commands with the same `command_id`.
     */
    #[Optional('command_id')]
    public ?string $commandID;

    /**
     * Optional configuration parameters to dial new participant into a conference.
     */
    #[Optional('conference_config')]
    public ?ConferenceConfig $conferenceConfig;

    /**
     * Starts a Conversation Relay session automatically when the answered/dialed call is answered. This embedded shape is supported on `answer` and `dial`. It uses public field names (`url`, `dtmf_detection`, `greeting`, `voice`, `language`, etc.) and maps them to the underlying Conversation Relay action. `client_state`, `tts_language`, and `transcription_language` inside this object are ignored; use the parent command's `client_state` and `command_id` fields instead.
     */
    #[Optional('conversation_relay_config')]
    public ?ConversationRelayEmbeddedConfig $conversationRelayConfig;

    /**
     * Custom headers to be added to the SIP INVITE.
     *
     * @var list<CustomSipHeader>|null $customHeaders
     */
    #[Optional('custom_headers', list: CustomSipHeader::class)]
    public ?array $customHeaders;

    /**
     * Enables deepfake detection on the call. When enabled, audio from the remote party is streamed to a detection service that analyzes whether the voice is AI-generated. Results are delivered via the `call.deepfake_detection.result` webhook.
     */
    #[Optional('deepfake_detection')]
    public ?DeepfakeDetection $deepfakeDetection;

    #[Optional('dialogflow_config')]
    public ?DialogflowConfig $dialogflowConfig;

    /**
     * The `to` number of an active inbound call, in +E164 format. Telnyx checks whether there is currently an active inbound call where `to` matches this `diversion` value and `from` matches the `from` number supplied for this request. If such a call exists, the `from` number is treated as verified (since it is already on an active inbound call to you) and can be used as the caller id for this outbound call.
     */
    #[Optional]
    public ?string $diversion;

    /**
     * Enables Dialogflow for the current call. The default value is false.
     */
    #[Optional('enable_dialogflow')]
    public ?bool $enableDialogflow;

    /**
     * Whether Telnyx reconnects to `stream_url` when the WebSocket connection drops unexpectedly. A reconnect uses the same `stream_url`, including its query string, and the same authentication token. Telnyx currently makes up to 4 connection attempts per disconnect, over several seconds. If the connection can't be restored, Telnyx sends a `streaming.failed` webhook and the call continues. When `false`, a disconnect ends the stream; if streaming had already started, Telnyx sends `streaming.stopped` instead of `streaming.failed`. See [Reconnects](https://developers.telnyx.com/docs/voice/programmable-voice/media-streaming#reconnects).
     */
    #[Optional('enable_reconnect')]
    public ?bool $enableReconnect;

    /**
     * The `from_display_name` string to be used as the caller id name (SIP From Display Name) presented to the destination (`to` number). The string should have a maximum of 128 characters, containing only letters, numbers, spaces, and -_~!.+ special characters. If ommited, the display name will be the same as the number in the `from` field.
     */
    #[Optional('from_display_name')]
    public ?string $fromDisplayName;

    /**
     * Use another call's control id for sharing the same call session id.
     */
    #[Optional('link_to')]
    public ?string $linkTo;

    /**
     * Defines whether media should be encrypted on the call. For SIP URI destinations, media encryption can also be requested per endpoint with the `secure` URI parameter: `;secure=true` or `;secure=srtp` enables SRTP, and `;secure=dtls` enables DTLS. This parameter, when set to `SRTP` or `DTLS`, takes precedence over the per-endpoint `secure` value.
     *
     * @var value-of<MediaEncryption>|null $mediaEncryption
     */
    #[Optional('media_encryption', enum: MediaEncryption::class)]
    public ?string $mediaEncryption;

    /**
     * The media_name of a file to be played back to the callee when the call is answered. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     */
    #[Optional('media_name')]
    public ?string $mediaName;

    /**
     * If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg. When park_after_unbridge is set, link_to becomes required.
     *
     * @var value-of<ParkAfterUnbridge>|null $parkAfterUnbridge
     */
    #[Optional('park_after_unbridge', enum: ParkAfterUnbridge::class)]
    public ?string $parkAfterUnbridge;

    /**
     * The list of comma-separated codecs in a preferred order for the forked media to be received.
     */
    #[Optional('preferred_codecs')]
    public ?string $preferredCodecs;

    /**
     * Prevents bridging and hangs up the call if the target is already bridged. Disabled by default.
     */
    #[Optional('prevent_double_bridge')]
    public ?bool $preventDoubleBridge;

    /**
     * Indicates the privacy level to be used for the call. When set to `id`, caller ID information (name and number) will be hidden from the called party. When set to `none` or omitted, caller ID will be shown normally.
     *
     * @var value-of<Privacy>|null $privacy
     */
    #[Optional(enum: Privacy::class)]
    public ?string $privacy;

    /**
     * Start recording automatically after an event. Disabled by default.
     *
     * @var value-of<Record>|null $record
     */
    #[Optional(enum: Record::class)]
    public ?string $record;

    /**
     * Defines which channel should be recorded ('single' or 'dual') when `record` is specified.
     *
     * @var value-of<RecordChannels>|null $recordChannels
     */
    #[Optional('record_channels', enum: RecordChannels::class)]
    public ?string $recordChannels;

    /**
     * The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     */
    #[Optional('record_custom_file_name')]
    public ?string $recordCustomFileName;

    /**
     * Defines the format of the recording ('wav' or 'mp3') when `record` is specified.
     *
     * @var value-of<RecordFormat>|null $recordFormat
     */
    #[Optional('record_format', enum: RecordFormat::class)]
    public ?string $recordFormat;

    /**
     * Defines the maximum length for the recording in seconds when `record` is specified. The minimum value is 0. The maximum value is 43200. The default value is 0 (infinite).
     */
    #[Optional('record_max_length')]
    public ?int $recordMaxLength;

    /**
     * Applies to the recording started with `record`. Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     *
     * @var list<value-of<RecordRedaction>>|null $recordRedaction
     */
    #[Optional('record_redaction', list: RecordRedaction::class)]
    public ?array $recordRedaction;

    /**
     * The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected when `record` is specified. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     */
    #[Optional('record_timeout_secs')]
    public ?int $recordTimeoutSecs;

    /**
     * The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     *
     * @var value-of<RecordTrack>|null $recordTrack
     */
    #[Optional('record_track', enum: RecordTrack::class)]
    public ?string $recordTrack;

    /**
     * When set to `trim-silence`, silence will be removed from the beginning and end of the recording.
     *
     * @var value-of<RecordTrim>|null $recordTrim
     */
    #[Optional('record_trim', enum: RecordTrim::class)]
    public ?string $recordTrim;

    /**
     * Whether to keep trying the remaining routing paths (e.g. alternate providers/gateways) for the same destination after `timeout_secs` is reached for the current attempt. When set to `false`, reaching `timeout_secs` aborts the entire dial attempt and the `call.hangup` webhook reports a `hangup_cause` of `no_answer` instead of `timeout`.
     */
    #[Optional('retry_on_timeout')]
    public ?bool $retryOnTimeout;

    /**
     * When set to true, routes the call directly to the mobile device associated with the destination Telnyx Mobile number, bypassing Inbound Calls Interception configured in the Telnyx Portal under Mobile Numbers → select the number → Voice → Call Interception. Use this when transferring an intercepted call to the mobile device to prevent the call from being intercepted again. Defaults to false.
     */
    #[Optional('route_to_mobile')]
    public ?bool $routeToMobile;

    /**
     * DTMF digits to send automatically after the called party answers. Useful for reaching an extension behind an IVR (e.g. `"200"` to dial extension 200 once the called party picks up). Allowed characters: `0-9`, `A-D`, `w` (0.5s pause), `W` (1s pause), `*`, `#`. Maximum 64 characters. When omitted, no automatic DTMF is sent. May also be supplied inline by appending `,<digits>` to `to` (e.g. `to=+18004247767,200`); if both forms are present, this explicit field takes precedence.
     */
    #[Optional('send_digits_on_answer')]
    public ?string $sendDigitsOnAnswer;

    /**
     * Generate silence RTP packets when no transmission available.
     */
    #[Optional('send_silence_when_idle')]
    public ?bool $sendSilenceWhenIdle;

    /**
     * SIP Authentication password used for SIP challenges.
     */
    #[Optional('sip_auth_password')]
    public ?string $sipAuthPassword;

    /**
     * SIP Authentication username used for SIP challenges.
     */
    #[Optional('sip_auth_username')]
    public ?string $sipAuthUsername;

    /**
     * SIP headers to be added to the SIP INVITE request. Currently only User-to-User header is supported.
     *
     * @var list<SipHeader>|null $sipHeaders
     */
    #[Optional('sip_headers', list: SipHeader::class)]
    public ?array $sipHeaders;

    /**
     * Defines the SIP region to be used for the call.
     *
     * @var value-of<SipRegion>|null $sipRegion
     */
    #[Optional('sip_region', enum: SipRegion::class)]
    public ?string $sipRegion;

    /**
     * Defines SIP transport protocol to be used on the call.
     *
     * @var value-of<SipTransportProtocol>|null $sipTransportProtocol
     */
    #[Optional('sip_transport_protocol', enum: SipTransportProtocol::class)]
    public ?string $sipTransportProtocol;

    /**
     * Use this field to modify sound effects, for example adjust the pitch.
     */
    #[Optional('sound_modifications')]
    public ?SoundModifications $soundModifications;

    /**
     * An authentication token to be sent as part of the WebSocket connection when using streaming. Maximum length is 4000 characters.
     */
    #[Optional('stream_auth_token')]
    public ?string $streamAuthToken;

    /**
     * Indicates codec for bidirectional streaming RTP payloads. Used only with stream_bidirectional_mode=rtp. Case sensitive.
     *
     * @var value-of<StreamBidirectionalCodec>|null $streamBidirectionalCodec
     */
    #[Optional(
        'stream_bidirectional_codec',
        enum: StreamBidirectionalCodec::class
    )]
    public ?string $streamBidirectionalCodec;

    /**
     * Configures method of bidirectional streaming (mp3, rtp).
     *
     * @var value-of<StreamBidirectionalMode>|null $streamBidirectionalMode
     */
    #[Optional('stream_bidirectional_mode', enum: StreamBidirectionalMode::class)]
    public ?string $streamBidirectionalMode;

    /**
     * Audio sampling rate.
     *
     * @var value-of<StreamBidirectionalSamplingRate>|null $streamBidirectionalSamplingRate
     */
    #[Optional(
        'stream_bidirectional_sampling_rate',
        enum: StreamBidirectionalSamplingRate::class,
    )]
    public ?int $streamBidirectionalSamplingRate;

    /**
     * Specifies which call legs should receive the bidirectional stream audio.
     *
     * @var value-of<StreamBidirectionalTargetLegs>|null $streamBidirectionalTargetLegs
     */
    #[Optional(
        'stream_bidirectional_target_legs',
        enum: StreamBidirectionalTargetLegs::class,
    )]
    public ?string $streamBidirectionalTargetLegs;

    /**
     * Specifies the codec to be used for the streamed audio. When set to 'default' or when transcoding is not possible, the codec from the call will be used.
     *
     * @var value-of<StreamCodec>|null $streamCodec
     */
    #[Optional('stream_codec', enum: StreamCodec::class)]
    public ?string $streamCodec;

    /**
     * Establish websocket connection before dialing the destination. This is useful for cases where the websocket connection takes a long time to establish.
     */
    #[Optional('stream_establish_before_call_originate')]
    public ?bool $streamEstablishBeforeCallOriginate;

    /**
     * Specifies which track should be streamed.
     *
     * @var value-of<StreamTrack>|null $streamTrack
     */
    #[Optional('stream_track', enum: StreamTrack::class)]
    public ?string $streamTrack;

    /**
     * The destination WebSocket address where the stream is going to be delivered.
     */
    #[Optional('stream_url')]
    public ?string $streamURL;

    /**
     * The call leg which will be supervised by the new call.
     */
    #[Optional('supervise_call_control_id')]
    public ?string $superviseCallControlID;

    /**
     * The role of the supervisor call. 'barge' means that supervisor call hears and is being heard by both ends of the call (caller & callee). 'whisper' means that only supervised_call_control_id hears supervisor but supervisor can hear everything. 'monitor' means that nobody can hear supervisor call, but supervisor can hear everything on the call.
     *
     * @var value-of<SupervisorRole>|null $supervisorRole
     */
    #[Optional('supervisor_role', enum: SupervisorRole::class)]
    public ?string $supervisorRole;

    /**
     * Sets the maximum duration of a Call Control Leg in seconds. If the time limit is reached, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `time_limit` will be sent. For example, by setting a time limit of 120 seconds, a Call Leg will be automatically terminated two minutes after being answered. The default time limit is 14,400 seconds (4 hours). The maximum allowed call length is 43,200 seconds (12 hours).
     */
    #[Optional('time_limit_secs')]
    public ?int $timeLimitSecs;

    /**
     * The number of seconds that Telnyx will wait for the call to be answered by the destination to which it is being called. If the timeout is reached before an answer is received, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `timeout` will be sent. Minimum value is 5 seconds. Maximum value is 600 seconds.
     */
    #[Optional('timeout_secs')]
    public ?int $timeoutSecs;

    /**
     * Enable transcription upon call answer. The default value is false.
     */
    #[Optional]
    public ?bool $transcription;

    #[Optional('transcription_config')]
    public ?TranscriptionStartRequest $transcriptionConfig;

    /**
     * A map of event types to retry policies. Each retry policy contains an array of `retries_ms` specifying the delays between retry attempts in milliseconds. Maximum 5 retries, total delay cannot exceed 60 seconds.
     *
     * @var array<string,WebhookRetriesPolicy>|null $webhookRetriesPolicies
     */
    #[Optional('webhook_retries_policies', map: WebhookRetriesPolicy::class)]
    public ?array $webhookRetriesPolicies;

    /**
     * Use this field to override the URL for which Telnyx will send subsequent webhooks to for this call.
     */
    #[Optional('webhook_url')]
    public ?string $webhookURL;

    /**
     * HTTP request type used for `webhook_url`.
     *
     * @var value-of<WebhookURLMethod>|null $webhookURLMethod
     */
    #[Optional('webhook_url_method', enum: WebhookURLMethod::class)]
    public ?string $webhookURLMethod;

    /**
     * A map of event types to arrays of webhook URLs. When an event of the specified type occurs, the webhook URLs associated with that event type will be called instead of the default webhook URL. Events not mapped here will use the default webhook URL.
     *
     * @var array<string,list<string>>|null $webhookURLs
     */
    #[Optional('webhook_urls', map: new ListOf('string'))]
    public ?array $webhookURLs;

    /**
     * HTTP request method to invoke `webhook_urls`.
     *
     * @var value-of<WebhookURLsMethod>|null $webhookURLsMethod
     */
    #[Optional('webhook_urls_method', enum: WebhookURLsMethod::class)]
    public ?string $webhookURLsMethod;

    /**
     * `new CallDialParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CallDialParams::with(connectionID: ..., from: ..., to: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CallDialParams)->withConnectionID(...)->withFrom(...)->withTo(...)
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
     * @param ToShape $to
     * @param AnsweringMachineDetection|value-of<AnsweringMachineDetection>|null $answeringMachineDetection
     * @param AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape|null $answeringMachineDetectionConfig
     * @param CallAssistantRequest|CallAssistantRequestShape|null $assistant
     * @param ConferenceConfig|ConferenceConfigShape|null $conferenceConfig
     * @param ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape|null $conversationRelayConfig
     * @param list<CustomSipHeader|CustomSipHeaderShape>|null $customHeaders
     * @param DeepfakeDetection|DeepfakeDetectionShape|null $deepfakeDetection
     * @param DialogflowConfig|DialogflowConfigShape|null $dialogflowConfig
     * @param MediaEncryption|value-of<MediaEncryption>|null $mediaEncryption
     * @param ParkAfterUnbridge|value-of<ParkAfterUnbridge>|null $parkAfterUnbridge
     * @param Privacy|value-of<Privacy>|null $privacy
     * @param Record|value-of<Record>|null $record
     * @param RecordChannels|value-of<RecordChannels>|null $recordChannels
     * @param RecordFormat|value-of<RecordFormat>|null $recordFormat
     * @param list<RecordRedaction|value-of<RecordRedaction>>|null $recordRedaction
     * @param RecordTrack|value-of<RecordTrack>|null $recordTrack
     * @param RecordTrim|value-of<RecordTrim>|null $recordTrim
     * @param list<SipHeader|SipHeaderShape>|null $sipHeaders
     * @param SipRegion|value-of<SipRegion>|null $sipRegion
     * @param SipTransportProtocol|value-of<SipTransportProtocol>|null $sipTransportProtocol
     * @param SoundModifications|SoundModificationsShape|null $soundModifications
     * @param StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>|null $streamBidirectionalCodec
     * @param StreamBidirectionalMode|value-of<StreamBidirectionalMode>|null $streamBidirectionalMode
     * @param StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate>|null $streamBidirectionalSamplingRate
     * @param StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs>|null $streamBidirectionalTargetLegs
     * @param StreamCodec|value-of<StreamCodec>|null $streamCodec
     * @param StreamTrack|value-of<StreamTrack>|null $streamTrack
     * @param SupervisorRole|value-of<SupervisorRole>|null $supervisorRole
     * @param TranscriptionStartRequest|TranscriptionStartRequestShape|null $transcriptionConfig
     * @param array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape>|null $webhookRetriesPolicies
     * @param WebhookURLMethod|value-of<WebhookURLMethod>|null $webhookURLMethod
     * @param array<string,list<string>>|null $webhookURLs
     * @param WebhookURLsMethod|value-of<WebhookURLsMethod>|null $webhookURLsMethod
     */
    public static function with(
        string $connectionID,
        string $from,
        string|array $to,
        AnsweringMachineDetection|string|null $answeringMachineDetection = null,
        AnsweringMachineDetectionConfig|array|null $answeringMachineDetectionConfig = null,
        CallAssistantRequest|array|null $assistant = null,
        ?string $audioURL = null,
        ?string $billingGroupID = null,
        ?bool $bridgeIntent = null,
        ?bool $bridgeOnAnswer = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ConferenceConfig|array|null $conferenceConfig = null,
        ConversationRelayEmbeddedConfig|array|null $conversationRelayConfig = null,
        ?array $customHeaders = null,
        DeepfakeDetection|array|null $deepfakeDetection = null,
        DialogflowConfig|array|null $dialogflowConfig = null,
        ?string $diversion = null,
        ?bool $enableDialogflow = null,
        ?bool $enableReconnect = null,
        ?string $fromDisplayName = null,
        ?string $linkTo = null,
        MediaEncryption|string|null $mediaEncryption = null,
        ?string $mediaName = null,
        ParkAfterUnbridge|string|null $parkAfterUnbridge = null,
        ?string $preferredCodecs = null,
        ?bool $preventDoubleBridge = null,
        Privacy|string|null $privacy = null,
        Record|string|null $record = null,
        RecordChannels|string|null $recordChannels = null,
        ?string $recordCustomFileName = null,
        RecordFormat|string|null $recordFormat = null,
        ?int $recordMaxLength = null,
        ?array $recordRedaction = null,
        ?int $recordTimeoutSecs = null,
        RecordTrack|string|null $recordTrack = null,
        RecordTrim|string|null $recordTrim = null,
        ?bool $retryOnTimeout = null,
        ?bool $routeToMobile = null,
        ?string $sendDigitsOnAnswer = null,
        ?bool $sendSilenceWhenIdle = null,
        ?string $sipAuthPassword = null,
        ?string $sipAuthUsername = null,
        ?array $sipHeaders = null,
        SipRegion|string|null $sipRegion = null,
        SipTransportProtocol|string|null $sipTransportProtocol = null,
        SoundModifications|array|null $soundModifications = null,
        ?string $streamAuthToken = null,
        StreamBidirectionalCodec|string|null $streamBidirectionalCodec = null,
        StreamBidirectionalMode|string|null $streamBidirectionalMode = null,
        StreamBidirectionalSamplingRate|int|null $streamBidirectionalSamplingRate = null,
        StreamBidirectionalTargetLegs|string|null $streamBidirectionalTargetLegs = null,
        StreamCodec|string|null $streamCodec = null,
        ?bool $streamEstablishBeforeCallOriginate = null,
        StreamTrack|string|null $streamTrack = null,
        ?string $streamURL = null,
        ?string $superviseCallControlID = null,
        SupervisorRole|string|null $supervisorRole = null,
        ?int $timeLimitSecs = null,
        ?int $timeoutSecs = null,
        ?bool $transcription = null,
        TranscriptionStartRequest|array|null $transcriptionConfig = null,
        ?array $webhookRetriesPolicies = null,
        ?string $webhookURL = null,
        WebhookURLMethod|string|null $webhookURLMethod = null,
        ?array $webhookURLs = null,
        WebhookURLsMethod|string|null $webhookURLsMethod = null,
    ): self {
        $self = new self;

        $self['connectionID'] = $connectionID;
        $self['from'] = $from;
        $self['to'] = $to;

        null !== $answeringMachineDetection && $self['answeringMachineDetection'] = $answeringMachineDetection;
        null !== $answeringMachineDetectionConfig && $self['answeringMachineDetectionConfig'] = $answeringMachineDetectionConfig;
        null !== $assistant && $self['assistant'] = $assistant;
        null !== $audioURL && $self['audioURL'] = $audioURL;
        null !== $billingGroupID && $self['billingGroupID'] = $billingGroupID;
        null !== $bridgeIntent && $self['bridgeIntent'] = $bridgeIntent;
        null !== $bridgeOnAnswer && $self['bridgeOnAnswer'] = $bridgeOnAnswer;
        null !== $clientState && $self['clientState'] = $clientState;
        null !== $commandID && $self['commandID'] = $commandID;
        null !== $conferenceConfig && $self['conferenceConfig'] = $conferenceConfig;
        null !== $conversationRelayConfig && $self['conversationRelayConfig'] = $conversationRelayConfig;
        null !== $customHeaders && $self['customHeaders'] = $customHeaders;
        null !== $deepfakeDetection && $self['deepfakeDetection'] = $deepfakeDetection;
        null !== $dialogflowConfig && $self['dialogflowConfig'] = $dialogflowConfig;
        null !== $diversion && $self['diversion'] = $diversion;
        null !== $enableDialogflow && $self['enableDialogflow'] = $enableDialogflow;
        null !== $enableReconnect && $self['enableReconnect'] = $enableReconnect;
        null !== $fromDisplayName && $self['fromDisplayName'] = $fromDisplayName;
        null !== $linkTo && $self['linkTo'] = $linkTo;
        null !== $mediaEncryption && $self['mediaEncryption'] = $mediaEncryption;
        null !== $mediaName && $self['mediaName'] = $mediaName;
        null !== $parkAfterUnbridge && $self['parkAfterUnbridge'] = $parkAfterUnbridge;
        null !== $preferredCodecs && $self['preferredCodecs'] = $preferredCodecs;
        null !== $preventDoubleBridge && $self['preventDoubleBridge'] = $preventDoubleBridge;
        null !== $privacy && $self['privacy'] = $privacy;
        null !== $record && $self['record'] = $record;
        null !== $recordChannels && $self['recordChannels'] = $recordChannels;
        null !== $recordCustomFileName && $self['recordCustomFileName'] = $recordCustomFileName;
        null !== $recordFormat && $self['recordFormat'] = $recordFormat;
        null !== $recordMaxLength && $self['recordMaxLength'] = $recordMaxLength;
        null !== $recordRedaction && $self['recordRedaction'] = $recordRedaction;
        null !== $recordTimeoutSecs && $self['recordTimeoutSecs'] = $recordTimeoutSecs;
        null !== $recordTrack && $self['recordTrack'] = $recordTrack;
        null !== $recordTrim && $self['recordTrim'] = $recordTrim;
        null !== $retryOnTimeout && $self['retryOnTimeout'] = $retryOnTimeout;
        null !== $routeToMobile && $self['routeToMobile'] = $routeToMobile;
        null !== $sendDigitsOnAnswer && $self['sendDigitsOnAnswer'] = $sendDigitsOnAnswer;
        null !== $sendSilenceWhenIdle && $self['sendSilenceWhenIdle'] = $sendSilenceWhenIdle;
        null !== $sipAuthPassword && $self['sipAuthPassword'] = $sipAuthPassword;
        null !== $sipAuthUsername && $self['sipAuthUsername'] = $sipAuthUsername;
        null !== $sipHeaders && $self['sipHeaders'] = $sipHeaders;
        null !== $sipRegion && $self['sipRegion'] = $sipRegion;
        null !== $sipTransportProtocol && $self['sipTransportProtocol'] = $sipTransportProtocol;
        null !== $soundModifications && $self['soundModifications'] = $soundModifications;
        null !== $streamAuthToken && $self['streamAuthToken'] = $streamAuthToken;
        null !== $streamBidirectionalCodec && $self['streamBidirectionalCodec'] = $streamBidirectionalCodec;
        null !== $streamBidirectionalMode && $self['streamBidirectionalMode'] = $streamBidirectionalMode;
        null !== $streamBidirectionalSamplingRate && $self['streamBidirectionalSamplingRate'] = $streamBidirectionalSamplingRate;
        null !== $streamBidirectionalTargetLegs && $self['streamBidirectionalTargetLegs'] = $streamBidirectionalTargetLegs;
        null !== $streamCodec && $self['streamCodec'] = $streamCodec;
        null !== $streamEstablishBeforeCallOriginate && $self['streamEstablishBeforeCallOriginate'] = $streamEstablishBeforeCallOriginate;
        null !== $streamTrack && $self['streamTrack'] = $streamTrack;
        null !== $streamURL && $self['streamURL'] = $streamURL;
        null !== $superviseCallControlID && $self['superviseCallControlID'] = $superviseCallControlID;
        null !== $supervisorRole && $self['supervisorRole'] = $supervisorRole;
        null !== $timeLimitSecs && $self['timeLimitSecs'] = $timeLimitSecs;
        null !== $timeoutSecs && $self['timeoutSecs'] = $timeoutSecs;
        null !== $transcription && $self['transcription'] = $transcription;
        null !== $transcriptionConfig && $self['transcriptionConfig'] = $transcriptionConfig;
        null !== $webhookRetriesPolicies && $self['webhookRetriesPolicies'] = $webhookRetriesPolicies;
        null !== $webhookURL && $self['webhookURL'] = $webhookURL;
        null !== $webhookURLMethod && $self['webhookURLMethod'] = $webhookURLMethod;
        null !== $webhookURLs && $self['webhookURLs'] = $webhookURLs;
        null !== $webhookURLsMethod && $self['webhookURLsMethod'] = $webhookURLsMethod;

        return $self;
    }

    /**
     * The ID of the Call Control App (formerly ID of the connection) to be used when dialing the destination.
     */
    public function withConnectionID(string $connectionID): self
    {
        $self = clone $this;
        $self['connectionID'] = $connectionID;

        return $self;
    }

    /**
     * The `from` number to be used as the caller id presented to the destination (`to` number). The number should be in +E164 format.
     */
    public function withFrom(string $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * The DID or SIP URI to dial out to. Multiple DID or SIP URIs can be provided using an array of strings. For SIP URI destinations, append `;secure=true` or `;secure=srtp` to enable SRTP media encryption for that endpoint, or `;secure=dtls` to enable DTLS media encryption for that endpoint. If `media_encryption` is set to `SRTP` or `DTLS`, it takes precedence over any per-endpoint `secure` URI parameter. For a single string destination, you may append a comma followed by DTMF digits (e.g. `+18004247767,200`) to play those digits as DTMF once the called party answers — equivalent to setting `send_digits_on_answer` separately. If both are present, the explicit `send_digits_on_answer` parameter takes precedence. This shorthand is not supported when `to` is an array.
     *
     * @param ToShape $to
     */
    public function withTo(string|array $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }

    /**
     * Enables Answering Machine Detection. Telnyx offers Premium and Standard detections. With Premium detection, when a call is answered, Telnyx runs real-time detection and sends a `call.machine.premium.detection.ended` webhook with one of the following results: `human_residence`, `human_business`, `machine`, `silence` or `fax_detected`. If we detect a beep, we also send a `call.machine.premium.greeting.ended` webhook with the result of `beep_detected`. If we detect a beep before `call.machine.premium.detection.ended` we only send `call.machine.premium.greeting.ended`, and if we detect a beep after `call.machine.premium.detection.ended`, we send both webhooks. With Standard detection, when a call is answered, Telnyx runs real-time detection to determine if it was picked up by a human or a machine and sends an `call.machine.detection.ended` webhook with the analysis result. If `greeting_end` or `detect_words` is used and a `machine` is detected, you will receive another `call.machine.greeting.ended` webhook when the answering machine greeting ends with a beep or silence. If `detect_beep` is used, you will only receive `call.machine.greeting.ended` if a beep is detected. If `answering_machine_detection` is set to `premium_ios_call_screening_detection`, Premium AMD runs with iOS Call Screening support: after an initial `machine` result, Telnyx listens for the iOS call-screening prompt to end or for an Apple Call Screening tone, sends `call.machine.premium.greeting.ended` with `result=prompt_ended` or `call.machine.premium.call_screening.detected` with `result=screening` respectively. When the Apple Call Screening tone is detected, Premium AMD is restarted on the screened call and a `call.machine.premium.detection.ended` webhook with the post-screening classification follows.
     *
     * @param AnsweringMachineDetection|value-of<AnsweringMachineDetection> $answeringMachineDetection
     */
    public function withAnsweringMachineDetection(
        AnsweringMachineDetection|string $answeringMachineDetection
    ): self {
        $self = clone $this;
        $self['answeringMachineDetection'] = $answeringMachineDetection;

        return $self;
    }

    /**
     * Optional configuration parameters to modify 'answering_machine_detection' performance. Only `total_analysis_time_millis` and `greeting_duration_millis` parameters are applicable when `premium` is selected as answering_machine_detection. `prompt_end_timeout_millis` is additionally applicable when `premium_ios_call_screening_detection` is selected.
     *
     * @param AnsweringMachineDetectionConfig|AnsweringMachineDetectionConfigShape $answeringMachineDetectionConfig
     */
    public function withAnsweringMachineDetectionConfig(
        AnsweringMachineDetectionConfig|array $answeringMachineDetectionConfig
    ): self {
        $self = clone $this;
        $self['answeringMachineDetectionConfig'] = $answeringMachineDetectionConfig;

        return $self;
    }

    /**
     * AI Assistant configuration and per-call overrides. All fields except `id` are optional. Omitted assistant fields use the stored configuration. Supplied `voice_settings` and `transcription` objects replace their stored objects rather than merging individual settings; include every setting you want to retain. `dynamic_variables` are merged, with request values taking precedence.
     *
     * @param CallAssistantRequest|CallAssistantRequestShape $assistant
     */
    public function withAssistant(CallAssistantRequest|array $assistant): self
    {
        $self = clone $this;
        $self['assistant'] = $assistant;

        return $self;
    }

    /**
     * The URL of a file to be played back to the callee when the call is answered. The URL can point to either a WAV or MP3 file. media_name and audio_url cannot be used together in one request.
     */
    public function withAudioURL(string $audioURL): self
    {
        $self = clone $this;
        $self['audioURL'] = $audioURL;

        return $self;
    }

    /**
     * Use this field to set the Billing Group ID for the call. Must be a valid and existing Billing Group ID.
     */
    public function withBillingGroupID(string $billingGroupID): self
    {
        $self = clone $this;
        $self['billingGroupID'] = $billingGroupID;

        return $self;
    }

    /**
     * Indicates the intent to bridge this call with the call specified in link_to. When bridge_intent is true, link_to becomes required and the from number will be overwritten by the from number from the linked call.
     */
    public function withBridgeIntent(bool $bridgeIntent): self
    {
        $self = clone $this;
        $self['bridgeIntent'] = $bridgeIntent;

        return $self;
    }

    /**
     * Whether to automatically bridge answered call to the call specified in link_to. When bridge_on_answer is true, link_to becomes required.
     */
    public function withBridgeOnAnswer(bool $bridgeOnAnswer): self
    {
        $self = clone $this;
        $self['bridgeOnAnswer'] = $bridgeOnAnswer;

        return $self;
    }

    /**
     * Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     */
    public function withClientState(string $clientState): self
    {
        $self = clone $this;
        $self['clientState'] = $clientState;

        return $self;
    }

    /**
     * Use this field to avoid duplicate commands. Telnyx will ignore others Dial commands with the same `command_id`.
     */
    public function withCommandID(string $commandID): self
    {
        $self = clone $this;
        $self['commandID'] = $commandID;

        return $self;
    }

    /**
     * Optional configuration parameters to dial new participant into a conference.
     *
     * @param ConferenceConfig|ConferenceConfigShape $conferenceConfig
     */
    public function withConferenceConfig(
        ConferenceConfig|array $conferenceConfig
    ): self {
        $self = clone $this;
        $self['conferenceConfig'] = $conferenceConfig;

        return $self;
    }

    /**
     * Starts a Conversation Relay session automatically when the answered/dialed call is answered. This embedded shape is supported on `answer` and `dial`. It uses public field names (`url`, `dtmf_detection`, `greeting`, `voice`, `language`, etc.) and maps them to the underlying Conversation Relay action. `client_state`, `tts_language`, and `transcription_language` inside this object are ignored; use the parent command's `client_state` and `command_id` fields instead.
     *
     * @param ConversationRelayEmbeddedConfig|ConversationRelayEmbeddedConfigShape $conversationRelayConfig
     */
    public function withConversationRelayConfig(
        ConversationRelayEmbeddedConfig|array $conversationRelayConfig
    ): self {
        $self = clone $this;
        $self['conversationRelayConfig'] = $conversationRelayConfig;

        return $self;
    }

    /**
     * Custom headers to be added to the SIP INVITE.
     *
     * @param list<CustomSipHeader|CustomSipHeaderShape> $customHeaders
     */
    public function withCustomHeaders(array $customHeaders): self
    {
        $self = clone $this;
        $self['customHeaders'] = $customHeaders;

        return $self;
    }

    /**
     * Enables deepfake detection on the call. When enabled, audio from the remote party is streamed to a detection service that analyzes whether the voice is AI-generated. Results are delivered via the `call.deepfake_detection.result` webhook.
     *
     * @param DeepfakeDetection|DeepfakeDetectionShape $deepfakeDetection
     */
    public function withDeepfakeDetection(
        DeepfakeDetection|array $deepfakeDetection
    ): self {
        $self = clone $this;
        $self['deepfakeDetection'] = $deepfakeDetection;

        return $self;
    }

    /**
     * @param DialogflowConfig|DialogflowConfigShape $dialogflowConfig
     */
    public function withDialogflowConfig(
        DialogflowConfig|array $dialogflowConfig
    ): self {
        $self = clone $this;
        $self['dialogflowConfig'] = $dialogflowConfig;

        return $self;
    }

    /**
     * The `to` number of an active inbound call, in +E164 format. Telnyx checks whether there is currently an active inbound call where `to` matches this `diversion` value and `from` matches the `from` number supplied for this request. If such a call exists, the `from` number is treated as verified (since it is already on an active inbound call to you) and can be used as the caller id for this outbound call.
     */
    public function withDiversion(string $diversion): self
    {
        $self = clone $this;
        $self['diversion'] = $diversion;

        return $self;
    }

    /**
     * Enables Dialogflow for the current call. The default value is false.
     */
    public function withEnableDialogflow(bool $enableDialogflow): self
    {
        $self = clone $this;
        $self['enableDialogflow'] = $enableDialogflow;

        return $self;
    }

    /**
     * Whether Telnyx reconnects to `stream_url` when the WebSocket connection drops unexpectedly. A reconnect uses the same `stream_url`, including its query string, and the same authentication token. Telnyx currently makes up to 4 connection attempts per disconnect, over several seconds. If the connection can't be restored, Telnyx sends a `streaming.failed` webhook and the call continues. When `false`, a disconnect ends the stream; if streaming had already started, Telnyx sends `streaming.stopped` instead of `streaming.failed`. See [Reconnects](https://developers.telnyx.com/docs/voice/programmable-voice/media-streaming#reconnects).
     */
    public function withEnableReconnect(bool $enableReconnect): self
    {
        $self = clone $this;
        $self['enableReconnect'] = $enableReconnect;

        return $self;
    }

    /**
     * The `from_display_name` string to be used as the caller id name (SIP From Display Name) presented to the destination (`to` number). The string should have a maximum of 128 characters, containing only letters, numbers, spaces, and -_~!.+ special characters. If ommited, the display name will be the same as the number in the `from` field.
     */
    public function withFromDisplayName(string $fromDisplayName): self
    {
        $self = clone $this;
        $self['fromDisplayName'] = $fromDisplayName;

        return $self;
    }

    /**
     * Use another call's control id for sharing the same call session id.
     */
    public function withLinkTo(string $linkTo): self
    {
        $self = clone $this;
        $self['linkTo'] = $linkTo;

        return $self;
    }

    /**
     * Defines whether media should be encrypted on the call. For SIP URI destinations, media encryption can also be requested per endpoint with the `secure` URI parameter: `;secure=true` or `;secure=srtp` enables SRTP, and `;secure=dtls` enables DTLS. This parameter, when set to `SRTP` or `DTLS`, takes precedence over the per-endpoint `secure` value.
     *
     * @param MediaEncryption|value-of<MediaEncryption> $mediaEncryption
     */
    public function withMediaEncryption(
        MediaEncryption|string $mediaEncryption
    ): self {
        $self = clone $this;
        $self['mediaEncryption'] = $mediaEncryption;

        return $self;
    }

    /**
     * The media_name of a file to be played back to the callee when the call is answered. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     */
    public function withMediaName(string $mediaName): self
    {
        $self = clone $this;
        $self['mediaName'] = $mediaName;

        return $self;
    }

    /**
     * If supplied with the value `self`, the current leg will be parked after unbridge. If not set, the default behavior is to hang up the leg. When park_after_unbridge is set, link_to becomes required.
     *
     * @param ParkAfterUnbridge|value-of<ParkAfterUnbridge> $parkAfterUnbridge
     */
    public function withParkAfterUnbridge(
        ParkAfterUnbridge|string $parkAfterUnbridge
    ): self {
        $self = clone $this;
        $self['parkAfterUnbridge'] = $parkAfterUnbridge;

        return $self;
    }

    /**
     * The list of comma-separated codecs in a preferred order for the forked media to be received.
     */
    public function withPreferredCodecs(string $preferredCodecs): self
    {
        $self = clone $this;
        $self['preferredCodecs'] = $preferredCodecs;

        return $self;
    }

    /**
     * Prevents bridging and hangs up the call if the target is already bridged. Disabled by default.
     */
    public function withPreventDoubleBridge(bool $preventDoubleBridge): self
    {
        $self = clone $this;
        $self['preventDoubleBridge'] = $preventDoubleBridge;

        return $self;
    }

    /**
     * Indicates the privacy level to be used for the call. When set to `id`, caller ID information (name and number) will be hidden from the called party. When set to `none` or omitted, caller ID will be shown normally.
     *
     * @param Privacy|value-of<Privacy> $privacy
     */
    public function withPrivacy(Privacy|string $privacy): self
    {
        $self = clone $this;
        $self['privacy'] = $privacy;

        return $self;
    }

    /**
     * Start recording automatically after an event. Disabled by default.
     *
     * @param Record|value-of<Record> $record
     */
    public function withRecord(Record|string $record): self
    {
        $self = clone $this;
        $self['record'] = $record;

        return $self;
    }

    /**
     * Defines which channel should be recorded ('single' or 'dual') when `record` is specified.
     *
     * @param RecordChannels|value-of<RecordChannels> $recordChannels
     */
    public function withRecordChannels(
        RecordChannels|string $recordChannels
    ): self {
        $self = clone $this;
        $self['recordChannels'] = $recordChannels;

        return $self;
    }

    /**
     * The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     */
    public function withRecordCustomFileName(string $recordCustomFileName): self
    {
        $self = clone $this;
        $self['recordCustomFileName'] = $recordCustomFileName;

        return $self;
    }

    /**
     * Defines the format of the recording ('wav' or 'mp3') when `record` is specified.
     *
     * @param RecordFormat|value-of<RecordFormat> $recordFormat
     */
    public function withRecordFormat(RecordFormat|string $recordFormat): self
    {
        $self = clone $this;
        $self['recordFormat'] = $recordFormat;

        return $self;
    }

    /**
     * Defines the maximum length for the recording in seconds when `record` is specified. The minimum value is 0. The maximum value is 43200. The default value is 0 (infinite).
     */
    public function withRecordMaxLength(int $recordMaxLength): self
    {
        $self = clone $this;
        $self['recordMaxLength'] = $recordMaxLength;

        return $self;
    }

    /**
     * Applies to the recording started with `record`. Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     *
     * @param list<RecordRedaction|value-of<RecordRedaction>> $recordRedaction
     */
    public function withRecordRedaction(array $recordRedaction): self
    {
        $self = clone $this;
        $self['recordRedaction'] = $recordRedaction;

        return $self;
    }

    /**
     * The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected when `record` is specified. The timer only starts when the speech is detected. Please note that call transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     */
    public function withRecordTimeoutSecs(int $recordTimeoutSecs): self
    {
        $self = clone $this;
        $self['recordTimeoutSecs'] = $recordTimeoutSecs;

        return $self;
    }

    /**
     * The audio track to be recorded. Can be either `both`, `inbound` or `outbound`. If only single track is specified (`inbound`, `outbound`), `channels` configuration is ignored and it will be recorded as mono (single channel).
     *
     * @param RecordTrack|value-of<RecordTrack> $recordTrack
     */
    public function withRecordTrack(RecordTrack|string $recordTrack): self
    {
        $self = clone $this;
        $self['recordTrack'] = $recordTrack;

        return $self;
    }

    /**
     * When set to `trim-silence`, silence will be removed from the beginning and end of the recording.
     *
     * @param RecordTrim|value-of<RecordTrim> $recordTrim
     */
    public function withRecordTrim(RecordTrim|string $recordTrim): self
    {
        $self = clone $this;
        $self['recordTrim'] = $recordTrim;

        return $self;
    }

    /**
     * Whether to keep trying the remaining routing paths (e.g. alternate providers/gateways) for the same destination after `timeout_secs` is reached for the current attempt. When set to `false`, reaching `timeout_secs` aborts the entire dial attempt and the `call.hangup` webhook reports a `hangup_cause` of `no_answer` instead of `timeout`.
     */
    public function withRetryOnTimeout(bool $retryOnTimeout): self
    {
        $self = clone $this;
        $self['retryOnTimeout'] = $retryOnTimeout;

        return $self;
    }

    /**
     * When set to true, routes the call directly to the mobile device associated with the destination Telnyx Mobile number, bypassing Inbound Calls Interception configured in the Telnyx Portal under Mobile Numbers → select the number → Voice → Call Interception. Use this when transferring an intercepted call to the mobile device to prevent the call from being intercepted again. Defaults to false.
     */
    public function withRouteToMobile(bool $routeToMobile): self
    {
        $self = clone $this;
        $self['routeToMobile'] = $routeToMobile;

        return $self;
    }

    /**
     * DTMF digits to send automatically after the called party answers. Useful for reaching an extension behind an IVR (e.g. `"200"` to dial extension 200 once the called party picks up). Allowed characters: `0-9`, `A-D`, `w` (0.5s pause), `W` (1s pause), `*`, `#`. Maximum 64 characters. When omitted, no automatic DTMF is sent. May also be supplied inline by appending `,<digits>` to `to` (e.g. `to=+18004247767,200`); if both forms are present, this explicit field takes precedence.
     */
    public function withSendDigitsOnAnswer(string $sendDigitsOnAnswer): self
    {
        $self = clone $this;
        $self['sendDigitsOnAnswer'] = $sendDigitsOnAnswer;

        return $self;
    }

    /**
     * Generate silence RTP packets when no transmission available.
     */
    public function withSendSilenceWhenIdle(bool $sendSilenceWhenIdle): self
    {
        $self = clone $this;
        $self['sendSilenceWhenIdle'] = $sendSilenceWhenIdle;

        return $self;
    }

    /**
     * SIP Authentication password used for SIP challenges.
     */
    public function withSipAuthPassword(string $sipAuthPassword): self
    {
        $self = clone $this;
        $self['sipAuthPassword'] = $sipAuthPassword;

        return $self;
    }

    /**
     * SIP Authentication username used for SIP challenges.
     */
    public function withSipAuthUsername(string $sipAuthUsername): self
    {
        $self = clone $this;
        $self['sipAuthUsername'] = $sipAuthUsername;

        return $self;
    }

    /**
     * SIP headers to be added to the SIP INVITE request. Currently only User-to-User header is supported.
     *
     * @param list<SipHeader|SipHeaderShape> $sipHeaders
     */
    public function withSipHeaders(array $sipHeaders): self
    {
        $self = clone $this;
        $self['sipHeaders'] = $sipHeaders;

        return $self;
    }

    /**
     * Defines the SIP region to be used for the call.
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
     * Defines SIP transport protocol to be used on the call.
     *
     * @param SipTransportProtocol|value-of<SipTransportProtocol> $sipTransportProtocol
     */
    public function withSipTransportProtocol(
        SipTransportProtocol|string $sipTransportProtocol
    ): self {
        $self = clone $this;
        $self['sipTransportProtocol'] = $sipTransportProtocol;

        return $self;
    }

    /**
     * Use this field to modify sound effects, for example adjust the pitch.
     *
     * @param SoundModifications|SoundModificationsShape $soundModifications
     */
    public function withSoundModifications(
        SoundModifications|array $soundModifications
    ): self {
        $self = clone $this;
        $self['soundModifications'] = $soundModifications;

        return $self;
    }

    /**
     * An authentication token to be sent as part of the WebSocket connection when using streaming. Maximum length is 4000 characters.
     */
    public function withStreamAuthToken(string $streamAuthToken): self
    {
        $self = clone $this;
        $self['streamAuthToken'] = $streamAuthToken;

        return $self;
    }

    /**
     * Indicates codec for bidirectional streaming RTP payloads. Used only with stream_bidirectional_mode=rtp. Case sensitive.
     *
     * @param StreamBidirectionalCodec|value-of<StreamBidirectionalCodec> $streamBidirectionalCodec
     */
    public function withStreamBidirectionalCodec(
        StreamBidirectionalCodec|string $streamBidirectionalCodec
    ): self {
        $self = clone $this;
        $self['streamBidirectionalCodec'] = $streamBidirectionalCodec;

        return $self;
    }

    /**
     * Configures method of bidirectional streaming (mp3, rtp).
     *
     * @param StreamBidirectionalMode|value-of<StreamBidirectionalMode> $streamBidirectionalMode
     */
    public function withStreamBidirectionalMode(
        StreamBidirectionalMode|string $streamBidirectionalMode
    ): self {
        $self = clone $this;
        $self['streamBidirectionalMode'] = $streamBidirectionalMode;

        return $self;
    }

    /**
     * Audio sampling rate.
     *
     * @param StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate> $streamBidirectionalSamplingRate
     */
    public function withStreamBidirectionalSamplingRate(
        StreamBidirectionalSamplingRate|int $streamBidirectionalSamplingRate
    ): self {
        $self = clone $this;
        $self['streamBidirectionalSamplingRate'] = $streamBidirectionalSamplingRate;

        return $self;
    }

    /**
     * Specifies which call legs should receive the bidirectional stream audio.
     *
     * @param StreamBidirectionalTargetLegs|value-of<StreamBidirectionalTargetLegs> $streamBidirectionalTargetLegs
     */
    public function withStreamBidirectionalTargetLegs(
        StreamBidirectionalTargetLegs|string $streamBidirectionalTargetLegs
    ): self {
        $self = clone $this;
        $self['streamBidirectionalTargetLegs'] = $streamBidirectionalTargetLegs;

        return $self;
    }

    /**
     * Specifies the codec to be used for the streamed audio. When set to 'default' or when transcoding is not possible, the codec from the call will be used.
     *
     * @param StreamCodec|value-of<StreamCodec> $streamCodec
     */
    public function withStreamCodec(StreamCodec|string $streamCodec): self
    {
        $self = clone $this;
        $self['streamCodec'] = $streamCodec;

        return $self;
    }

    /**
     * Establish websocket connection before dialing the destination. This is useful for cases where the websocket connection takes a long time to establish.
     */
    public function withStreamEstablishBeforeCallOriginate(
        bool $streamEstablishBeforeCallOriginate
    ): self {
        $self = clone $this;
        $self['streamEstablishBeforeCallOriginate'] = $streamEstablishBeforeCallOriginate;

        return $self;
    }

    /**
     * Specifies which track should be streamed.
     *
     * @param StreamTrack|value-of<StreamTrack> $streamTrack
     */
    public function withStreamTrack(StreamTrack|string $streamTrack): self
    {
        $self = clone $this;
        $self['streamTrack'] = $streamTrack;

        return $self;
    }

    /**
     * The destination WebSocket address where the stream is going to be delivered.
     */
    public function withStreamURL(string $streamURL): self
    {
        $self = clone $this;
        $self['streamURL'] = $streamURL;

        return $self;
    }

    /**
     * The call leg which will be supervised by the new call.
     */
    public function withSuperviseCallControlID(
        string $superviseCallControlID
    ): self {
        $self = clone $this;
        $self['superviseCallControlID'] = $superviseCallControlID;

        return $self;
    }

    /**
     * The role of the supervisor call. 'barge' means that supervisor call hears and is being heard by both ends of the call (caller & callee). 'whisper' means that only supervised_call_control_id hears supervisor but supervisor can hear everything. 'monitor' means that nobody can hear supervisor call, but supervisor can hear everything on the call.
     *
     * @param SupervisorRole|value-of<SupervisorRole> $supervisorRole
     */
    public function withSupervisorRole(
        SupervisorRole|string $supervisorRole
    ): self {
        $self = clone $this;
        $self['supervisorRole'] = $supervisorRole;

        return $self;
    }

    /**
     * Sets the maximum duration of a Call Control Leg in seconds. If the time limit is reached, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `time_limit` will be sent. For example, by setting a time limit of 120 seconds, a Call Leg will be automatically terminated two minutes after being answered. The default time limit is 14,400 seconds (4 hours). The maximum allowed call length is 43,200 seconds (12 hours).
     */
    public function withTimeLimitSecs(int $timeLimitSecs): self
    {
        $self = clone $this;
        $self['timeLimitSecs'] = $timeLimitSecs;

        return $self;
    }

    /**
     * The number of seconds that Telnyx will wait for the call to be answered by the destination to which it is being called. If the timeout is reached before an answer is received, the call will hangup and a `call.hangup` webhook with a `hangup_cause` of `timeout` will be sent. Minimum value is 5 seconds. Maximum value is 600 seconds.
     */
    public function withTimeoutSecs(int $timeoutSecs): self
    {
        $self = clone $this;
        $self['timeoutSecs'] = $timeoutSecs;

        return $self;
    }

    /**
     * Enable transcription upon call answer. The default value is false.
     */
    public function withTranscription(bool $transcription): self
    {
        $self = clone $this;
        $self['transcription'] = $transcription;

        return $self;
    }

    /**
     * @param TranscriptionStartRequest|TranscriptionStartRequestShape $transcriptionConfig
     */
    public function withTranscriptionConfig(
        TranscriptionStartRequest|array $transcriptionConfig
    ): self {
        $self = clone $this;
        $self['transcriptionConfig'] = $transcriptionConfig;

        return $self;
    }

    /**
     * A map of event types to retry policies. Each retry policy contains an array of `retries_ms` specifying the delays between retry attempts in milliseconds. Maximum 5 retries, total delay cannot exceed 60 seconds.
     *
     * @param array<string,WebhookRetriesPolicy|WebhookRetriesPolicyShape> $webhookRetriesPolicies
     */
    public function withWebhookRetriesPolicies(
        array $webhookRetriesPolicies
    ): self {
        $self = clone $this;
        $self['webhookRetriesPolicies'] = $webhookRetriesPolicies;

        return $self;
    }

    /**
     * Use this field to override the URL for which Telnyx will send subsequent webhooks to for this call.
     */
    public function withWebhookURL(string $webhookURL): self
    {
        $self = clone $this;
        $self['webhookURL'] = $webhookURL;

        return $self;
    }

    /**
     * HTTP request type used for `webhook_url`.
     *
     * @param WebhookURLMethod|value-of<WebhookURLMethod> $webhookURLMethod
     */
    public function withWebhookURLMethod(
        WebhookURLMethod|string $webhookURLMethod
    ): self {
        $self = clone $this;
        $self['webhookURLMethod'] = $webhookURLMethod;

        return $self;
    }

    /**
     * A map of event types to arrays of webhook URLs. When an event of the specified type occurs, the webhook URLs associated with that event type will be called instead of the default webhook URL. Events not mapped here will use the default webhook URL.
     *
     * @param array<string,list<string>> $webhookURLs
     */
    public function withWebhookURLs(array $webhookURLs): self
    {
        $self = clone $this;
        $self['webhookURLs'] = $webhookURLs;

        return $self;
    }

    /**
     * HTTP request method to invoke `webhook_urls`.
     *
     * @param WebhookURLsMethod|value-of<WebhookURLsMethod> $webhookURLsMethod
     */
    public function withWebhookURLsMethod(
        WebhookURLsMethod|string $webhookURLsMethod
    ): self {
        $self = clone $this;
        $self['webhookURLsMethod'] = $webhookURLsMethod;

        return $self;
    }
}
