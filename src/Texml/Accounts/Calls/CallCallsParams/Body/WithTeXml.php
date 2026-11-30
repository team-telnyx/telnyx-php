<?php

declare(strict_types=1);

namespace Telnyx\Texml\Accounts\Calls\CallCallsParams\Body;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\AsyncAmdStatusCallbackMethod;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\CustomHeader;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\DeepfakeDetection;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\DeepfakeDetectionCallbackMethod;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\DetectionMode;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\MachineDetection;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\MachineDetectionBeepProfile;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\MediaEncryption;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\RecordingChannels;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\RecordingStatusCallbackMethod;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\RecordingTrack;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\SipRegion;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\StatusCallbackMethod;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\StreamBidirectionalCodec;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\StreamBidirectionalMode;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\StreamBidirectionalSamplingRate;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\StreamCodec;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\StreamTrack;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\SupervisingRole;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\Trim;
use Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\URLMethod;

/**
 * @phpstan-import-type CustomHeaderShape from \Telnyx\Texml\Accounts\Calls\CallCallsParams\Body\WithTeXml\CustomHeader
 *
 * @phpstan-type WithTeXmlShape = array{
 *   texml: string,
 *   applicationSid?: string|null,
 *   asyncAmd?: bool|null,
 *   asyncAmdStatusCallback?: string|null,
 *   asyncAmdStatusCallbackMethod?: null|AsyncAmdStatusCallbackMethod|value-of<AsyncAmdStatusCallbackMethod>,
 *   callerID?: string|null,
 *   cancelPlaybackOnDetectMessageEnd?: bool|null,
 *   cancelPlaybackOnMachineDetection?: bool|null,
 *   customHeaders?: list<CustomHeader|CustomHeaderShape>|null,
 *   deepfakeDetection?: null|DeepfakeDetection|value-of<DeepfakeDetection>,
 *   deepfakeDetectionCallbackMethod?: null|DeepfakeDetectionCallbackMethod|value-of<DeepfakeDetectionCallbackMethod>,
 *   deepfakeDetectionCallbackURL?: string|null,
 *   detectionMode?: null|DetectionMode|value-of<DetectionMode>,
 *   fallbackURL?: string|null,
 *   from?: string|null,
 *   machineDetection?: null|MachineDetection|value-of<MachineDetection>,
 *   machineDetectionBeepMaxFrequency?: int|null,
 *   machineDetectionBeepMinFrequency?: int|null,
 *   machineDetectionBeepMinToneDuration?: int|null,
 *   machineDetectionBeepProfile?: null|MachineDetectionBeepProfile|value-of<MachineDetectionBeepProfile>,
 *   machineDetectionBeepSpectralConfirmation?: bool|null,
 *   machineDetectionBeepSpectralMinPurity?: float|null,
 *   machineDetectionBeepSpectralRejectFaxCng?: bool|null,
 *   machineDetectionBeepSpectralWindow?: int|null,
 *   machineDetectionPromptEndTimeout?: int|null,
 *   machineDetectionSilenceTimeout?: int|null,
 *   machineDetectionSpeechEndThreshold?: int|null,
 *   machineDetectionSpeechThreshold?: int|null,
 *   machineDetectionTimeout?: int|null,
 *   mediaEncryption?: null|MediaEncryption|value-of<MediaEncryption>,
 *   preferredCodecs?: string|null,
 *   record?: bool|null,
 *   recordingChannels?: null|RecordingChannels|value-of<RecordingChannels>,
 *   recordingRedaction?: string|null,
 *   recordingStatusCallback?: string|null,
 *   recordingStatusCallbackEvent?: string|null,
 *   recordingStatusCallbackMethod?: null|RecordingStatusCallbackMethod|value-of<RecordingStatusCallbackMethod>,
 *   recordingTimeout?: int|null,
 *   recordingTrack?: null|RecordingTrack|value-of<RecordingTrack>,
 *   sendDigits?: string|null,
 *   sendRecordingURL?: bool|null,
 *   sipAuthPassword?: string|null,
 *   sipAuthUsername?: string|null,
 *   sipRegion?: null|SipRegion|value-of<SipRegion>,
 *   statusCallback?: string|null,
 *   statusCallbackEvent?: string|null,
 *   statusCallbackMethod?: null|StatusCallbackMethod|value-of<StatusCallbackMethod>,
 *   streamAuthToken?: string|null,
 *   streamBidirectionalCodec?: null|StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>,
 *   streamBidirectionalMode?: null|StreamBidirectionalMode|value-of<StreamBidirectionalMode>,
 *   streamBidirectionalSamplingRate?: null|StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate>,
 *   streamCodec?: null|StreamCodec|value-of<StreamCodec>,
 *   streamEstablishBeforeCallOriginate?: bool|null,
 *   streamTrack?: null|StreamTrack|value-of<StreamTrack>,
 *   streamURL?: string|null,
 *   superviseCallSid?: string|null,
 *   supervisingRole?: null|SupervisingRole|value-of<SupervisingRole>,
 *   timeLimit?: int|null,
 *   timeout?: int|null,
 *   to?: string|null,
 *   trim?: null|Trim|value-of<Trim>,
 *   url?: string|null,
 *   urlMethod?: null|URLMethod|value-of<URLMethod>,
 * }
 */
final class WithTeXml implements BaseModel
{
    /** @use SdkModel<WithTeXmlShape> */
    use SdkModel;

    /**
     * TeXML to be used as instructions for the call. If provided, the call will execute these instructions instead of fetching from the Url.
     */
    #[Required('Texml')]
    public string $texml;

    /**
     * The ID of the TeXML Application that will handle the call, for example `1293384261075731499`. The `ApplicationSid` name is kept for Twilio API compatibility, but the value is the numeric ID of one of your TeXML Applications (see the TeXML Applications API or the Mission Control Portal), not a Twilio `AP...` SID. If `Url` and `Texml` are omitted, Telnyx fetches instructions from the XML Request URL configured on this application.
     */
    #[Optional('ApplicationSid')]
    public ?string $applicationSid;

    /**
     * Select whether to perform answering machine detection in the background. By default execution is blocked until Answering Machine Detection is completed.
     */
    #[Optional('AsyncAmd')]
    public ?bool $asyncAmd;

    /**
     * URL destination for Telnyx to send AMD callback events to for the call.
     */
    #[Optional('AsyncAmdStatusCallback')]
    public ?string $asyncAmdStatusCallback;

    /**
     * HTTP request type used for `AsyncAmdStatusCallback`. The default value is inherited from TeXML Application setting.
     *
     * @var value-of<AsyncAmdStatusCallbackMethod>|null $asyncAmdStatusCallbackMethod
     */
    #[Optional(
        'AsyncAmdStatusCallbackMethod',
        enum: AsyncAmdStatusCallbackMethod::class
    )]
    public ?string $asyncAmdStatusCallbackMethod;

    /**
     * To be used as the caller id name (SIP From Display Name) presented to the destination (`To` number). The string should have a maximum of 128 characters, containing only letters, numbers, spaces, and `-_~!.+` special characters. If ommited, the display name will be the same as the number in the `From` field.
     */
    #[Optional('CallerId')]
    public ?string $callerID;

    /**
     * Whether to cancel ongoing playback on `greeting ended` detection. Defaults to `true`.
     */
    #[Optional('CancelPlaybackOnDetectMessageEnd')]
    public ?bool $cancelPlaybackOnDetectMessageEnd;

    /**
     * Whether to cancel ongoing playback on `machine` detection. Defaults to `true`.
     */
    #[Optional('CancelPlaybackOnMachineDetection')]
    public ?bool $cancelPlaybackOnMachineDetection;

    /**
     * Custom HTTP headers to be sent with the call. Each header should be an object with 'name' and 'value' properties.
     *
     * @var list<CustomHeader>|null $customHeaders
     */
    #[Optional('CustomHeaders', list: CustomHeader::class)]
    public ?array $customHeaders;

    /**
     * Enables Deepfake Detection on the dialed call. When enabled, audio from the remote party is analyzed to determine whether the voice is AI-generated. Results are delivered asynchronously via a callback.
     *
     * @var value-of<DeepfakeDetection>|null $deepfakeDetection
     */
    #[Optional('DeepfakeDetection', enum: DeepfakeDetection::class)]
    public ?string $deepfakeDetection;

    /**
     * HTTP request type used for `DeepfakeDetectionCallbackUrl`.
     *
     * @var value-of<DeepfakeDetectionCallbackMethod>|null $deepfakeDetectionCallbackMethod
     */
    #[Optional(
        'DeepfakeDetectionCallbackMethod',
        enum: DeepfakeDetectionCallbackMethod::class,
    )]
    public ?string $deepfakeDetectionCallbackMethod;

    /**
     * URL destination for Telnyx to send deepfake detection callback events to for the call.
     */
    #[Optional('DeepfakeDetectionCallbackUrl')]
    public ?string $deepfakeDetectionCallbackURL;

    /**
     * Allows you to choose between Regular, Premium, and PremiumCallScreening detections. See https://developers.telnyx.com/docs/voice/programmable-voice/answering-machine-detection.
     *
     * @var value-of<DetectionMode>|null $detectionMode
     */
    #[Optional('DetectionMode', enum: DetectionMode::class)]
    public ?string $detectionMode;

    /**
     * A failover URL for which Telnyx will retrieve the TeXML call instructions if the `Url` is not responding.
     */
    #[Optional('FallbackUrl')]
    public ?string $fallbackURL;

    /**
     * The phone number of the party that initiated the call. Phone numbers are formatted with a `+` and country code.
     */
    #[Optional('From')]
    public ?string $from;

    /**
     * Enables Answering Machine Detection.
     *
     * @var value-of<MachineDetection>|null $machineDetection
     */
    #[Optional('MachineDetection', enum: MachineDetection::class)]
    public ?string $machineDetection;

    /**
     * Highest frequency, in Hz, that a tone can reach and still be treated as a beep. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepMaxFrequency')]
    public ?int $machineDetectionBeepMaxFrequency;

    /**
     * Lowest frequency, in Hz, that a tone must reach to be treated as a beep. Raising it above 480 excludes North American ringback (440 + 480 Hz), which can otherwise be reported as a beep when the `freq_only` profile is in use. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepMinFrequency')]
    public ?int $machineDetectionBeepMinFrequency;

    /**
     * Shortest tone, in milliseconds, that can be treated as a beep. Raising it rejects brief tones such as call-progress blips. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepMinToneDuration')]
    public ?int $machineDetectionBeepMinToneDuration;

    /**
     * Selects which detectors must validate a beep. `both` requires the amplitude and frequency detectors to agree. `freq_only` uses the frequency detector alone, for beeps whose volume is too unsteady for the default profile. Only used when MachineDetection is enabled.
     *
     * @var value-of<MachineDetectionBeepProfile>|null $machineDetectionBeepProfile
     */
    #[Optional(
        'MachineDetectionBeepProfile',
        enum: MachineDetectionBeepProfile::class
    )]
    public ?string $machineDetectionBeepProfile;

    /**
     * When enabled, a candidate beep must pass an additional spectral check before it is reported. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepSpectralConfirmation')]
    public ?bool $machineDetectionBeepSpectralConfirmation;

    /**
     * Minimum spectral purity, from 0 to 1, for a tone to be treated as a beep. Raising it rejects mixed tones such as ringback, which combines two frequencies. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepSpectralMinPurity')]
    public ?float $machineDetectionBeepSpectralMinPurity;

    /**
     * When enabled, the fax CNG tone is rejected rather than reported as a beep. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepSpectralRejectFaxCng')]
    public ?bool $machineDetectionBeepSpectralRejectFaxCng;

    /**
     * Length of the spectral confirmation window, in milliseconds. Only used when MachineDetection is enabled.
     */
    #[Optional('MachineDetectionBeepSpectralWindow')]
    public ?int $machineDetectionBeepSpectralWindow;

    /**
     * Silence duration threshold after a call screening prompt before ending prompt detection, in milliseconds. Used when `DetectionMode` is `PremiumCallScreening`.
     */
    #[Optional('MachineDetectionPromptEndTimeout')]
    public ?int $machineDetectionPromptEndTimeout;

    /**
     * If initial silence duration is greater than this value, consider it a machine. Ignored when `premium` detection is used.
     */
    #[Optional('MachineDetectionSilenceTimeout')]
    public ?int $machineDetectionSilenceTimeout;

    /**
     * Silence duration threshold after a greeting message or voice for it be considered human. Ignored when `premium` detection is used.
     */
    #[Optional('MachineDetectionSpeechEndThreshold')]
    public ?int $machineDetectionSpeechEndThreshold;

    /**
     * Maximum threshold of a human greeting. If greeting longer than this value, considered machine. Ignored when `premium` detection is used.
     */
    #[Optional('MachineDetectionSpeechThreshold')]
    public ?int $machineDetectionSpeechThreshold;

    /**
     * Maximum timeout threshold in milliseconds for overall detection.
     */
    #[Optional('MachineDetectionTimeout')]
    public ?int $machineDetectionTimeout;

    /**
     * Defines whether media should be encrypted on the call. When set to `SRTP`, the call will use Secure Real-time Transport Protocol for media encryption. When set to `DTLS`, the call will use DTLS for media encryption. Only supported for SIP destinations.
     *
     * @var value-of<MediaEncryption>|null $mediaEncryption
     */
    #[Optional('MediaEncryption', enum: MediaEncryption::class)]
    public ?string $mediaEncryption;

    /**
     * The list of comma-separated codecs to be offered on a call.
     */
    #[Optional('PreferredCodecs')]
    public ?string $preferredCodecs;

    /**
     * Whether to record the entire participant's call leg. Defaults to `false`.
     */
    #[Optional('Record')]
    public ?bool $record;

    /**
     * The number of channels in the final recording. Defaults to `mono`.
     *
     * @var value-of<RecordingChannels>|null $recordingChannels
     */
    #[Optional('RecordingChannels', enum: RecordingChannels::class)]
    public ?string $recordingChannels;

    /**
     * Silences spoken details of the given kinds in the recording: one or more of `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions), separated by commas, for example `pci,pii`. Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     */
    #[Optional('RecordingRedaction')]
    public ?string $recordingRedaction;

    /**
     * The URL the recording callbacks will be sent to.
     */
    #[Optional('RecordingStatusCallback')]
    public ?string $recordingStatusCallback;

    /**
     * The changes to the recording's state that should generate a call to `RecoridngStatusCallback`. Can be: `in-progress`, `completed` and `absent`. Separate multiple values with a space. Defaults to `completed`.
     */
    #[Optional('RecordingStatusCallbackEvent')]
    public ?string $recordingStatusCallbackEvent;

    /**
     * HTTP request type used for `RecordingStatusCallback`. Defaults to `POST`.
     *
     * @var value-of<RecordingStatusCallbackMethod>|null $recordingStatusCallbackMethod
     */
    #[Optional(
        'RecordingStatusCallbackMethod',
        enum: RecordingStatusCallbackMethod::class
    )]
    public ?string $recordingStatusCallbackMethod;

    /**
     * The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected. The timer only starts when the speech is detected. Please note that the transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     */
    #[Optional('RecordingTimeout')]
    public ?int $recordingTimeout;

    /**
     * The audio track to record for the call. The default is `both`.
     *
     * @var value-of<RecordingTrack>|null $recordingTrack
     */
    #[Optional('RecordingTrack', enum: RecordingTrack::class)]
    public ?string $recordingTrack;

    /**
     * DTMF digits to send automatically after the called party answers, e.g. to reach an extension behind an IVR. Allowed characters: `0-9`, `A-D`, `w` (0.5s pause), `W` (1s pause), `*`, `#`. Maximum 64 characters.
     */
    #[Optional('SendDigits')]
    public ?string $sendDigits;

    /**
     * Whether to send RecordingUrl in webhooks.
     */
    #[Optional('SendRecordingUrl')]
    public ?bool $sendRecordingURL;

    /**
     * The password to use for SIP authentication.
     */
    #[Optional('SipAuthPassword')]
    public ?string $sipAuthPassword;

    /**
     * The username to use for SIP authentication.
     */
    #[Optional('SipAuthUsername')]
    public ?string $sipAuthUsername;

    /**
     * Defines the SIP region to be used for the call.
     *
     * @var value-of<SipRegion>|null $sipRegion
     */
    #[Optional('SipRegion', enum: SipRegion::class)]
    public ?string $sipRegion;

    /**
     * URL destination for Telnyx to send status callback events to for the call.
     */
    #[Optional('StatusCallback')]
    public ?string $statusCallback;

    /**
     * The call events for which Telnyx should send a webhook. Multiple events can be defined when separated by a space.
     */
    #[Optional('StatusCallbackEvent')]
    public ?string $statusCallbackEvent;

    /**
     * HTTP request type used for `StatusCallback`.
     *
     * @var value-of<StatusCallbackMethod>|null $statusCallbackMethod
     */
    #[Optional('StatusCallbackMethod', enum: StatusCallbackMethod::class)]
    public ?string $statusCallbackMethod;

    /**
     * An authentication token for the WebSocket server. It is sent as the `x-telnyx-streaming-auth-token` header of the WebSocket handshake and repeated as `connected.x-telnyx-streaming-auth-token` in the `connected` event. Maximum length is 4000 characters. Requires `StreamUrl`.
     */
    #[Optional('StreamAuthToken')]
    public ?string $streamAuthToken;

    /**
     * Indicates the codec for bidirectional streaming RTP payloads. Used only with `StreamBidirectionalMode=rtp`. Case sensitive. Requires `StreamUrl`.
     *
     * @var value-of<StreamBidirectionalCodec>|null $streamBidirectionalCodec
     */
    #[Optional('StreamBidirectionalCodec', enum: StreamBidirectionalCodec::class)]
    public ?string $streamBidirectionalCodec;

    /**
     * Configures the method of bidirectional streaming: `mp3` or `rtp`. Requires `StreamUrl`.
     *
     * @var value-of<StreamBidirectionalMode>|null $streamBidirectionalMode
     */
    #[Optional('StreamBidirectionalMode', enum: StreamBidirectionalMode::class)]
    public ?string $streamBidirectionalMode;

    /**
     * Audio sampling rate for bidirectional streaming, in Hz. Requires `StreamUrl`.
     *
     * @var value-of<StreamBidirectionalSamplingRate>|null $streamBidirectionalSamplingRate
     */
    #[Optional(
        'StreamBidirectionalSamplingRate',
        enum: StreamBidirectionalSamplingRate::class,
    )]
    public ?int $streamBidirectionalSamplingRate;

    /**
     * Specifies the codec to be used for the streamed audio. When set to `default` or when transcoding is not possible, the codec from the call will be used. Requires `StreamUrl`.
     *
     * @var value-of<StreamCodec>|null $streamCodec
     */
    #[Optional('StreamCodec', enum: StreamCodec::class)]
    public ?string $streamCodec;

    /**
     * Establishes the WebSocket connection before the destination is dialed, so no audio is missed while the connection is set up. If the WebSocket connection can't be established, the call is not placed and the request fails with a `422` error. `StreamUrl` is required when this is `true`.
     */
    #[Optional('StreamEstablishBeforeCallOriginate')]
    public ?bool $streamEstablishBeforeCallOriginate;

    /**
     * Specifies which track should be streamed. Requires `StreamUrl`.
     *
     * @var value-of<StreamTrack>|null $streamTrack
     */
    #[Optional('StreamTrack', enum: StreamTrack::class)]
    public ?string $streamTrack;

    /**
     * The destination WebSocket address where the call's media stream is delivered, for example `wss://www.example.com/websocket`. When set, a media stream is started on the outbound call. Required when any other `Stream*` parameter is set. Can't be combined with `SuperviseCallSid`.
     */
    #[Optional('StreamUrl')]
    public ?string $streamURL;

    /**
     * The call control ID of the existing call to supervise. When provided, the created leg will be added to the specified call in supervising mode. Status callbacks and action callbacks will NOT be sent for the supervising leg.
     */
    #[Optional('SuperviseCallSid')]
    public ?string $superviseCallSid;

    /**
     * The supervising role for the new leg. Determines the audio behavior: barge (hear both sides), whisper (only hear supervisor), monitor (hear both sides but supervisor muted). Default: barge.
     *
     * @var value-of<SupervisingRole>|null $supervisingRole
     */
    #[Optional('SupervisingRole', enum: SupervisingRole::class)]
    public ?string $supervisingRole;

    /**
     * The maximum duration of the call in seconds. The minimum value is 30 and the maximum value is 14400 (4 hours). Default is 14400 seconds.
     */
    #[Optional('TimeLimit')]
    public ?int $timeLimit;

    /**
     * The number of seconds to wait for the called party to answer the call before the call is canceled. The minimum value is 5 and the maximum value is 120. Default is 30 seconds.
     */
    #[Optional('Timeout')]
    public ?int $timeout;

    /**
     * The phone number of the called party. Phone numbers are formatted with a `+` and country code.
     */
    #[Optional('To')]
    public ?string $to;

    /**
     * Whether to trim any leading and trailing silence from the recording. Defaults to `trim-silence`.
     *
     * @var value-of<Trim>|null $trim
     */
    #[Optional('Trim', enum: Trim::class)]
    public ?string $trim;

    #[Optional('Url', nullable: true)]
    public ?string $url;

    /**
     * HTTP request type used for `Url`. The default value is inherited from TeXML Application setting.
     *
     * @var value-of<URLMethod>|null $urlMethod
     */
    #[Optional('UrlMethod', enum: URLMethod::class)]
    public ?string $urlMethod;

    /**
     * `new WithTeXml()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WithTeXml::with(texml: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WithTeXml)->withTexml(...)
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
     * @param AsyncAmdStatusCallbackMethod|value-of<AsyncAmdStatusCallbackMethod>|null $asyncAmdStatusCallbackMethod
     * @param list<CustomHeader|CustomHeaderShape>|null $customHeaders
     * @param DeepfakeDetection|value-of<DeepfakeDetection>|null $deepfakeDetection
     * @param DeepfakeDetectionCallbackMethod|value-of<DeepfakeDetectionCallbackMethod>|null $deepfakeDetectionCallbackMethod
     * @param DetectionMode|value-of<DetectionMode>|null $detectionMode
     * @param MachineDetection|value-of<MachineDetection>|null $machineDetection
     * @param MachineDetectionBeepProfile|value-of<MachineDetectionBeepProfile>|null $machineDetectionBeepProfile
     * @param MediaEncryption|value-of<MediaEncryption>|null $mediaEncryption
     * @param RecordingChannels|value-of<RecordingChannels>|null $recordingChannels
     * @param RecordingStatusCallbackMethod|value-of<RecordingStatusCallbackMethod>|null $recordingStatusCallbackMethod
     * @param RecordingTrack|value-of<RecordingTrack>|null $recordingTrack
     * @param SipRegion|value-of<SipRegion>|null $sipRegion
     * @param StatusCallbackMethod|value-of<StatusCallbackMethod>|null $statusCallbackMethod
     * @param StreamBidirectionalCodec|value-of<StreamBidirectionalCodec>|null $streamBidirectionalCodec
     * @param StreamBidirectionalMode|value-of<StreamBidirectionalMode>|null $streamBidirectionalMode
     * @param StreamBidirectionalSamplingRate|value-of<StreamBidirectionalSamplingRate>|null $streamBidirectionalSamplingRate
     * @param StreamCodec|value-of<StreamCodec>|null $streamCodec
     * @param StreamTrack|value-of<StreamTrack>|null $streamTrack
     * @param SupervisingRole|value-of<SupervisingRole>|null $supervisingRole
     * @param Trim|value-of<Trim>|null $trim
     * @param URLMethod|value-of<URLMethod>|null $urlMethod
     */
    public static function with(
        string $texml,
        string|Omitted|null $url = Omitted::VALUE,
        ?string $applicationSid = null,
        ?bool $asyncAmd = null,
        ?string $asyncAmdStatusCallback = null,
        AsyncAmdStatusCallbackMethod|string|null $asyncAmdStatusCallbackMethod = null,
        ?string $callerID = null,
        ?bool $cancelPlaybackOnDetectMessageEnd = null,
        ?bool $cancelPlaybackOnMachineDetection = null,
        ?array $customHeaders = null,
        DeepfakeDetection|string|null $deepfakeDetection = null,
        DeepfakeDetectionCallbackMethod|string|null $deepfakeDetectionCallbackMethod = null,
        ?string $deepfakeDetectionCallbackURL = null,
        DetectionMode|string|null $detectionMode = null,
        ?string $fallbackURL = null,
        ?string $from = null,
        MachineDetection|string|null $machineDetection = null,
        ?int $machineDetectionBeepMaxFrequency = null,
        ?int $machineDetectionBeepMinFrequency = null,
        ?int $machineDetectionBeepMinToneDuration = null,
        MachineDetectionBeepProfile|string|null $machineDetectionBeepProfile = null,
        ?bool $machineDetectionBeepSpectralConfirmation = null,
        ?float $machineDetectionBeepSpectralMinPurity = null,
        ?bool $machineDetectionBeepSpectralRejectFaxCng = null,
        ?int $machineDetectionBeepSpectralWindow = null,
        ?int $machineDetectionPromptEndTimeout = null,
        ?int $machineDetectionSilenceTimeout = null,
        ?int $machineDetectionSpeechEndThreshold = null,
        ?int $machineDetectionSpeechThreshold = null,
        ?int $machineDetectionTimeout = null,
        MediaEncryption|string|null $mediaEncryption = null,
        ?string $preferredCodecs = null,
        ?bool $record = null,
        RecordingChannels|string|null $recordingChannels = null,
        ?string $recordingRedaction = null,
        ?string $recordingStatusCallback = null,
        ?string $recordingStatusCallbackEvent = null,
        RecordingStatusCallbackMethod|string|null $recordingStatusCallbackMethod = null,
        ?int $recordingTimeout = null,
        RecordingTrack|string|null $recordingTrack = null,
        ?string $sendDigits = null,
        ?bool $sendRecordingURL = null,
        ?string $sipAuthPassword = null,
        ?string $sipAuthUsername = null,
        SipRegion|string|null $sipRegion = null,
        ?string $statusCallback = null,
        ?string $statusCallbackEvent = null,
        StatusCallbackMethod|string|null $statusCallbackMethod = null,
        ?string $streamAuthToken = null,
        StreamBidirectionalCodec|string|null $streamBidirectionalCodec = null,
        StreamBidirectionalMode|string|null $streamBidirectionalMode = null,
        StreamBidirectionalSamplingRate|int|null $streamBidirectionalSamplingRate = null,
        StreamCodec|string|null $streamCodec = null,
        ?bool $streamEstablishBeforeCallOriginate = null,
        StreamTrack|string|null $streamTrack = null,
        ?string $streamURL = null,
        ?string $superviseCallSid = null,
        SupervisingRole|string|null $supervisingRole = null,
        ?int $timeLimit = null,
        ?int $timeout = null,
        ?string $to = null,
        Trim|string|null $trim = null,
        URLMethod|string|null $urlMethod = null,
    ): self {
        $self = new self;

        $self['texml'] = $texml;

        null !== $applicationSid && $self['applicationSid'] = $applicationSid;
        null !== $asyncAmd && $self['asyncAmd'] = $asyncAmd;
        null !== $asyncAmdStatusCallback && $self['asyncAmdStatusCallback'] = $asyncAmdStatusCallback;
        null !== $asyncAmdStatusCallbackMethod && $self['asyncAmdStatusCallbackMethod'] = $asyncAmdStatusCallbackMethod;
        null !== $callerID && $self['callerID'] = $callerID;
        null !== $cancelPlaybackOnDetectMessageEnd && $self['cancelPlaybackOnDetectMessageEnd'] = $cancelPlaybackOnDetectMessageEnd;
        null !== $cancelPlaybackOnMachineDetection && $self['cancelPlaybackOnMachineDetection'] = $cancelPlaybackOnMachineDetection;
        null !== $customHeaders && $self['customHeaders'] = $customHeaders;
        null !== $deepfakeDetection && $self['deepfakeDetection'] = $deepfakeDetection;
        null !== $deepfakeDetectionCallbackMethod && $self['deepfakeDetectionCallbackMethod'] = $deepfakeDetectionCallbackMethod;
        null !== $deepfakeDetectionCallbackURL && $self['deepfakeDetectionCallbackURL'] = $deepfakeDetectionCallbackURL;
        null !== $detectionMode && $self['detectionMode'] = $detectionMode;
        null !== $fallbackURL && $self['fallbackURL'] = $fallbackURL;
        null !== $from && $self['from'] = $from;
        null !== $machineDetection && $self['machineDetection'] = $machineDetection;
        null !== $machineDetectionBeepMaxFrequency && $self['machineDetectionBeepMaxFrequency'] = $machineDetectionBeepMaxFrequency;
        null !== $machineDetectionBeepMinFrequency && $self['machineDetectionBeepMinFrequency'] = $machineDetectionBeepMinFrequency;
        null !== $machineDetectionBeepMinToneDuration && $self['machineDetectionBeepMinToneDuration'] = $machineDetectionBeepMinToneDuration;
        null !== $machineDetectionBeepProfile && $self['machineDetectionBeepProfile'] = $machineDetectionBeepProfile;
        null !== $machineDetectionBeepSpectralConfirmation && $self['machineDetectionBeepSpectralConfirmation'] = $machineDetectionBeepSpectralConfirmation;
        null !== $machineDetectionBeepSpectralMinPurity && $self['machineDetectionBeepSpectralMinPurity'] = $machineDetectionBeepSpectralMinPurity;
        null !== $machineDetectionBeepSpectralRejectFaxCng && $self['machineDetectionBeepSpectralRejectFaxCng'] = $machineDetectionBeepSpectralRejectFaxCng;
        null !== $machineDetectionBeepSpectralWindow && $self['machineDetectionBeepSpectralWindow'] = $machineDetectionBeepSpectralWindow;
        null !== $machineDetectionPromptEndTimeout && $self['machineDetectionPromptEndTimeout'] = $machineDetectionPromptEndTimeout;
        null !== $machineDetectionSilenceTimeout && $self['machineDetectionSilenceTimeout'] = $machineDetectionSilenceTimeout;
        null !== $machineDetectionSpeechEndThreshold && $self['machineDetectionSpeechEndThreshold'] = $machineDetectionSpeechEndThreshold;
        null !== $machineDetectionSpeechThreshold && $self['machineDetectionSpeechThreshold'] = $machineDetectionSpeechThreshold;
        null !== $machineDetectionTimeout && $self['machineDetectionTimeout'] = $machineDetectionTimeout;
        null !== $mediaEncryption && $self['mediaEncryption'] = $mediaEncryption;
        null !== $preferredCodecs && $self['preferredCodecs'] = $preferredCodecs;
        null !== $record && $self['record'] = $record;
        null !== $recordingChannels && $self['recordingChannels'] = $recordingChannels;
        null !== $recordingRedaction && $self['recordingRedaction'] = $recordingRedaction;
        null !== $recordingStatusCallback && $self['recordingStatusCallback'] = $recordingStatusCallback;
        null !== $recordingStatusCallbackEvent && $self['recordingStatusCallbackEvent'] = $recordingStatusCallbackEvent;
        null !== $recordingStatusCallbackMethod && $self['recordingStatusCallbackMethod'] = $recordingStatusCallbackMethod;
        null !== $recordingTimeout && $self['recordingTimeout'] = $recordingTimeout;
        null !== $recordingTrack && $self['recordingTrack'] = $recordingTrack;
        null !== $sendDigits && $self['sendDigits'] = $sendDigits;
        null !== $sendRecordingURL && $self['sendRecordingURL'] = $sendRecordingURL;
        null !== $sipAuthPassword && $self['sipAuthPassword'] = $sipAuthPassword;
        null !== $sipAuthUsername && $self['sipAuthUsername'] = $sipAuthUsername;
        null !== $sipRegion && $self['sipRegion'] = $sipRegion;
        null !== $statusCallback && $self['statusCallback'] = $statusCallback;
        null !== $statusCallbackEvent && $self['statusCallbackEvent'] = $statusCallbackEvent;
        null !== $statusCallbackMethod && $self['statusCallbackMethod'] = $statusCallbackMethod;
        null !== $streamAuthToken && $self['streamAuthToken'] = $streamAuthToken;
        null !== $streamBidirectionalCodec && $self['streamBidirectionalCodec'] = $streamBidirectionalCodec;
        null !== $streamBidirectionalMode && $self['streamBidirectionalMode'] = $streamBidirectionalMode;
        null !== $streamBidirectionalSamplingRate && $self['streamBidirectionalSamplingRate'] = $streamBidirectionalSamplingRate;
        null !== $streamCodec && $self['streamCodec'] = $streamCodec;
        null !== $streamEstablishBeforeCallOriginate && $self['streamEstablishBeforeCallOriginate'] = $streamEstablishBeforeCallOriginate;
        null !== $streamTrack && $self['streamTrack'] = $streamTrack;
        null !== $streamURL && $self['streamURL'] = $streamURL;
        null !== $superviseCallSid && $self['superviseCallSid'] = $superviseCallSid;
        null !== $supervisingRole && $self['supervisingRole'] = $supervisingRole;
        null !== $timeLimit && $self['timeLimit'] = $timeLimit;
        null !== $timeout && $self['timeout'] = $timeout;
        null !== $to && $self['to'] = $to;
        null !== $trim && $self['trim'] = $trim;
        Omitted::VALUE !== $url && $self['url'] = $url;
        null !== $urlMethod && $self['urlMethod'] = $urlMethod;

        return $self;
    }

    /**
     * TeXML to be used as instructions for the call. If provided, the call will execute these instructions instead of fetching from the Url.
     */
    public function withTexml(string $texml): self
    {
        $self = clone $this;
        $self['texml'] = $texml;

        return $self;
    }

    /**
     * The ID of the TeXML Application that will handle the call, for example `1293384261075731499`. The `ApplicationSid` name is kept for Twilio API compatibility, but the value is the numeric ID of one of your TeXML Applications (see the TeXML Applications API or the Mission Control Portal), not a Twilio `AP...` SID. If `Url` and `Texml` are omitted, Telnyx fetches instructions from the XML Request URL configured on this application.
     */
    public function withApplicationSid(string $applicationSid): self
    {
        $self = clone $this;
        $self['applicationSid'] = $applicationSid;

        return $self;
    }

    /**
     * Select whether to perform answering machine detection in the background. By default execution is blocked until Answering Machine Detection is completed.
     */
    public function withAsyncAmd(bool $asyncAmd): self
    {
        $self = clone $this;
        $self['asyncAmd'] = $asyncAmd;

        return $self;
    }

    /**
     * URL destination for Telnyx to send AMD callback events to for the call.
     */
    public function withAsyncAmdStatusCallback(
        string $asyncAmdStatusCallback
    ): self {
        $self = clone $this;
        $self['asyncAmdStatusCallback'] = $asyncAmdStatusCallback;

        return $self;
    }

    /**
     * HTTP request type used for `AsyncAmdStatusCallback`. The default value is inherited from TeXML Application setting.
     *
     * @param AsyncAmdStatusCallbackMethod|value-of<AsyncAmdStatusCallbackMethod> $asyncAmdStatusCallbackMethod
     */
    public function withAsyncAmdStatusCallbackMethod(
        AsyncAmdStatusCallbackMethod|string $asyncAmdStatusCallbackMethod
    ): self {
        $self = clone $this;
        $self['asyncAmdStatusCallbackMethod'] = $asyncAmdStatusCallbackMethod;

        return $self;
    }

    /**
     * To be used as the caller id name (SIP From Display Name) presented to the destination (`To` number). The string should have a maximum of 128 characters, containing only letters, numbers, spaces, and `-_~!.+` special characters. If ommited, the display name will be the same as the number in the `From` field.
     */
    public function withCallerID(string $callerID): self
    {
        $self = clone $this;
        $self['callerID'] = $callerID;

        return $self;
    }

    /**
     * Whether to cancel ongoing playback on `greeting ended` detection. Defaults to `true`.
     */
    public function withCancelPlaybackOnDetectMessageEnd(
        bool $cancelPlaybackOnDetectMessageEnd
    ): self {
        $self = clone $this;
        $self['cancelPlaybackOnDetectMessageEnd'] = $cancelPlaybackOnDetectMessageEnd;

        return $self;
    }

    /**
     * Whether to cancel ongoing playback on `machine` detection. Defaults to `true`.
     */
    public function withCancelPlaybackOnMachineDetection(
        bool $cancelPlaybackOnMachineDetection
    ): self {
        $self = clone $this;
        $self['cancelPlaybackOnMachineDetection'] = $cancelPlaybackOnMachineDetection;

        return $self;
    }

    /**
     * Custom HTTP headers to be sent with the call. Each header should be an object with 'name' and 'value' properties.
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
     * Enables Deepfake Detection on the dialed call. When enabled, audio from the remote party is analyzed to determine whether the voice is AI-generated. Results are delivered asynchronously via a callback.
     *
     * @param DeepfakeDetection|value-of<DeepfakeDetection> $deepfakeDetection
     */
    public function withDeepfakeDetection(
        DeepfakeDetection|string $deepfakeDetection
    ): self {
        $self = clone $this;
        $self['deepfakeDetection'] = $deepfakeDetection;

        return $self;
    }

    /**
     * HTTP request type used for `DeepfakeDetectionCallbackUrl`.
     *
     * @param DeepfakeDetectionCallbackMethod|value-of<DeepfakeDetectionCallbackMethod> $deepfakeDetectionCallbackMethod
     */
    public function withDeepfakeDetectionCallbackMethod(
        DeepfakeDetectionCallbackMethod|string $deepfakeDetectionCallbackMethod
    ): self {
        $self = clone $this;
        $self['deepfakeDetectionCallbackMethod'] = $deepfakeDetectionCallbackMethod;

        return $self;
    }

    /**
     * URL destination for Telnyx to send deepfake detection callback events to for the call.
     */
    public function withDeepfakeDetectionCallbackURL(
        string $deepfakeDetectionCallbackURL
    ): self {
        $self = clone $this;
        $self['deepfakeDetectionCallbackURL'] = $deepfakeDetectionCallbackURL;

        return $self;
    }

    /**
     * Allows you to choose between Regular, Premium, and PremiumCallScreening detections. See https://developers.telnyx.com/docs/voice/programmable-voice/answering-machine-detection.
     *
     * @param DetectionMode|value-of<DetectionMode> $detectionMode
     */
    public function withDetectionMode(DetectionMode|string $detectionMode): self
    {
        $self = clone $this;
        $self['detectionMode'] = $detectionMode;

        return $self;
    }

    /**
     * A failover URL for which Telnyx will retrieve the TeXML call instructions if the `Url` is not responding.
     */
    public function withFallbackURL(string $fallbackURL): self
    {
        $self = clone $this;
        $self['fallbackURL'] = $fallbackURL;

        return $self;
    }

    /**
     * The phone number of the party that initiated the call. Phone numbers are formatted with a `+` and country code.
     */
    public function withFrom(string $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * Enables Answering Machine Detection.
     *
     * @param MachineDetection|value-of<MachineDetection> $machineDetection
     */
    public function withMachineDetection(
        MachineDetection|string $machineDetection
    ): self {
        $self = clone $this;
        $self['machineDetection'] = $machineDetection;

        return $self;
    }

    /**
     * Highest frequency, in Hz, that a tone can reach and still be treated as a beep. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepMaxFrequency(
        int $machineDetectionBeepMaxFrequency
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepMaxFrequency'] = $machineDetectionBeepMaxFrequency;

        return $self;
    }

    /**
     * Lowest frequency, in Hz, that a tone must reach to be treated as a beep. Raising it above 480 excludes North American ringback (440 + 480 Hz), which can otherwise be reported as a beep when the `freq_only` profile is in use. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepMinFrequency(
        int $machineDetectionBeepMinFrequency
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepMinFrequency'] = $machineDetectionBeepMinFrequency;

        return $self;
    }

    /**
     * Shortest tone, in milliseconds, that can be treated as a beep. Raising it rejects brief tones such as call-progress blips. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepMinToneDuration(
        int $machineDetectionBeepMinToneDuration
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepMinToneDuration'] = $machineDetectionBeepMinToneDuration;

        return $self;
    }

    /**
     * Selects which detectors must validate a beep. `both` requires the amplitude and frequency detectors to agree. `freq_only` uses the frequency detector alone, for beeps whose volume is too unsteady for the default profile. Only used when MachineDetection is enabled.
     *
     * @param MachineDetectionBeepProfile|value-of<MachineDetectionBeepProfile> $machineDetectionBeepProfile
     */
    public function withMachineDetectionBeepProfile(
        MachineDetectionBeepProfile|string $machineDetectionBeepProfile
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepProfile'] = $machineDetectionBeepProfile;

        return $self;
    }

    /**
     * When enabled, a candidate beep must pass an additional spectral check before it is reported. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepSpectralConfirmation(
        bool $machineDetectionBeepSpectralConfirmation
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepSpectralConfirmation'] = $machineDetectionBeepSpectralConfirmation;

        return $self;
    }

    /**
     * Minimum spectral purity, from 0 to 1, for a tone to be treated as a beep. Raising it rejects mixed tones such as ringback, which combines two frequencies. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepSpectralMinPurity(
        float $machineDetectionBeepSpectralMinPurity
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepSpectralMinPurity'] = $machineDetectionBeepSpectralMinPurity;

        return $self;
    }

    /**
     * When enabled, the fax CNG tone is rejected rather than reported as a beep. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepSpectralRejectFaxCng(
        bool $machineDetectionBeepSpectralRejectFaxCng
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepSpectralRejectFaxCng'] = $machineDetectionBeepSpectralRejectFaxCng;

        return $self;
    }

    /**
     * Length of the spectral confirmation window, in milliseconds. Only used when MachineDetection is enabled.
     */
    public function withMachineDetectionBeepSpectralWindow(
        int $machineDetectionBeepSpectralWindow
    ): self {
        $self = clone $this;
        $self['machineDetectionBeepSpectralWindow'] = $machineDetectionBeepSpectralWindow;

        return $self;
    }

    /**
     * Silence duration threshold after a call screening prompt before ending prompt detection, in milliseconds. Used when `DetectionMode` is `PremiumCallScreening`.
     */
    public function withMachineDetectionPromptEndTimeout(
        int $machineDetectionPromptEndTimeout
    ): self {
        $self = clone $this;
        $self['machineDetectionPromptEndTimeout'] = $machineDetectionPromptEndTimeout;

        return $self;
    }

    /**
     * If initial silence duration is greater than this value, consider it a machine. Ignored when `premium` detection is used.
     */
    public function withMachineDetectionSilenceTimeout(
        int $machineDetectionSilenceTimeout
    ): self {
        $self = clone $this;
        $self['machineDetectionSilenceTimeout'] = $machineDetectionSilenceTimeout;

        return $self;
    }

    /**
     * Silence duration threshold after a greeting message or voice for it be considered human. Ignored when `premium` detection is used.
     */
    public function withMachineDetectionSpeechEndThreshold(
        int $machineDetectionSpeechEndThreshold
    ): self {
        $self = clone $this;
        $self['machineDetectionSpeechEndThreshold'] = $machineDetectionSpeechEndThreshold;

        return $self;
    }

    /**
     * Maximum threshold of a human greeting. If greeting longer than this value, considered machine. Ignored when `premium` detection is used.
     */
    public function withMachineDetectionSpeechThreshold(
        int $machineDetectionSpeechThreshold
    ): self {
        $self = clone $this;
        $self['machineDetectionSpeechThreshold'] = $machineDetectionSpeechThreshold;

        return $self;
    }

    /**
     * Maximum timeout threshold in milliseconds for overall detection.
     */
    public function withMachineDetectionTimeout(
        int $machineDetectionTimeout
    ): self {
        $self = clone $this;
        $self['machineDetectionTimeout'] = $machineDetectionTimeout;

        return $self;
    }

    /**
     * Defines whether media should be encrypted on the call. When set to `SRTP`, the call will use Secure Real-time Transport Protocol for media encryption. When set to `DTLS`, the call will use DTLS for media encryption. Only supported for SIP destinations.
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
     * The list of comma-separated codecs to be offered on a call.
     */
    public function withPreferredCodecs(string $preferredCodecs): self
    {
        $self = clone $this;
        $self['preferredCodecs'] = $preferredCodecs;

        return $self;
    }

    /**
     * Whether to record the entire participant's call leg. Defaults to `false`.
     */
    public function withRecord(bool $record): self
    {
        $self = clone $this;
        $self['record'] = $record;

        return $self;
    }

    /**
     * The number of channels in the final recording. Defaults to `mono`.
     *
     * @param RecordingChannels|value-of<RecordingChannels> $recordingChannels
     */
    public function withRecordingChannels(
        RecordingChannels|string $recordingChannels
    ): self {
        $self = clone $this;
        $self['recordingChannels'] = $recordingChannels;

        return $self;
    }

    /**
     * Silences spoken details of the given kinds in the recording: one or more of `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions), separated by commas, for example `pci,pii`. Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     */
    public function withRecordingRedaction(string $recordingRedaction): self
    {
        $self = clone $this;
        $self['recordingRedaction'] = $recordingRedaction;

        return $self;
    }

    /**
     * The URL the recording callbacks will be sent to.
     */
    public function withRecordingStatusCallback(
        string $recordingStatusCallback
    ): self {
        $self = clone $this;
        $self['recordingStatusCallback'] = $recordingStatusCallback;

        return $self;
    }

    /**
     * The changes to the recording's state that should generate a call to `RecoridngStatusCallback`. Can be: `in-progress`, `completed` and `absent`. Separate multiple values with a space. Defaults to `completed`.
     */
    public function withRecordingStatusCallbackEvent(
        string $recordingStatusCallbackEvent
    ): self {
        $self = clone $this;
        $self['recordingStatusCallbackEvent'] = $recordingStatusCallbackEvent;

        return $self;
    }

    /**
     * HTTP request type used for `RecordingStatusCallback`. Defaults to `POST`.
     *
     * @param RecordingStatusCallbackMethod|value-of<RecordingStatusCallbackMethod> $recordingStatusCallbackMethod
     */
    public function withRecordingStatusCallbackMethod(
        RecordingStatusCallbackMethod|string $recordingStatusCallbackMethod
    ): self {
        $self = clone $this;
        $self['recordingStatusCallbackMethod'] = $recordingStatusCallbackMethod;

        return $self;
    }

    /**
     * The number of seconds that Telnyx will wait for the recording to be stopped if silence is detected. The timer only starts when the speech is detected. Please note that the transcription is used to detect silence and the related charge will be applied. The minimum value is 0. The default value is 0 (infinite).
     */
    public function withRecordingTimeout(int $recordingTimeout): self
    {
        $self = clone $this;
        $self['recordingTimeout'] = $recordingTimeout;

        return $self;
    }

    /**
     * The audio track to record for the call. The default is `both`.
     *
     * @param RecordingTrack|value-of<RecordingTrack> $recordingTrack
     */
    public function withRecordingTrack(
        RecordingTrack|string $recordingTrack
    ): self {
        $self = clone $this;
        $self['recordingTrack'] = $recordingTrack;

        return $self;
    }

    /**
     * DTMF digits to send automatically after the called party answers, e.g. to reach an extension behind an IVR. Allowed characters: `0-9`, `A-D`, `w` (0.5s pause), `W` (1s pause), `*`, `#`. Maximum 64 characters.
     */
    public function withSendDigits(string $sendDigits): self
    {
        $self = clone $this;
        $self['sendDigits'] = $sendDigits;

        return $self;
    }

    /**
     * Whether to send RecordingUrl in webhooks.
     */
    public function withSendRecordingURL(bool $sendRecordingURL): self
    {
        $self = clone $this;
        $self['sendRecordingURL'] = $sendRecordingURL;

        return $self;
    }

    /**
     * The password to use for SIP authentication.
     */
    public function withSipAuthPassword(string $sipAuthPassword): self
    {
        $self = clone $this;
        $self['sipAuthPassword'] = $sipAuthPassword;

        return $self;
    }

    /**
     * The username to use for SIP authentication.
     */
    public function withSipAuthUsername(string $sipAuthUsername): self
    {
        $self = clone $this;
        $self['sipAuthUsername'] = $sipAuthUsername;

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
     * URL destination for Telnyx to send status callback events to for the call.
     */
    public function withStatusCallback(string $statusCallback): self
    {
        $self = clone $this;
        $self['statusCallback'] = $statusCallback;

        return $self;
    }

    /**
     * The call events for which Telnyx should send a webhook. Multiple events can be defined when separated by a space.
     */
    public function withStatusCallbackEvent(string $statusCallbackEvent): self
    {
        $self = clone $this;
        $self['statusCallbackEvent'] = $statusCallbackEvent;

        return $self;
    }

    /**
     * HTTP request type used for `StatusCallback`.
     *
     * @param StatusCallbackMethod|value-of<StatusCallbackMethod> $statusCallbackMethod
     */
    public function withStatusCallbackMethod(
        StatusCallbackMethod|string $statusCallbackMethod
    ): self {
        $self = clone $this;
        $self['statusCallbackMethod'] = $statusCallbackMethod;

        return $self;
    }

    /**
     * An authentication token for the WebSocket server. It is sent as the `x-telnyx-streaming-auth-token` header of the WebSocket handshake and repeated as `connected.x-telnyx-streaming-auth-token` in the `connected` event. Maximum length is 4000 characters. Requires `StreamUrl`.
     */
    public function withStreamAuthToken(string $streamAuthToken): self
    {
        $self = clone $this;
        $self['streamAuthToken'] = $streamAuthToken;

        return $self;
    }

    /**
     * Indicates the codec for bidirectional streaming RTP payloads. Used only with `StreamBidirectionalMode=rtp`. Case sensitive. Requires `StreamUrl`.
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
     * Configures the method of bidirectional streaming: `mp3` or `rtp`. Requires `StreamUrl`.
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
     * Audio sampling rate for bidirectional streaming, in Hz. Requires `StreamUrl`.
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
     * Specifies the codec to be used for the streamed audio. When set to `default` or when transcoding is not possible, the codec from the call will be used. Requires `StreamUrl`.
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
     * Establishes the WebSocket connection before the destination is dialed, so no audio is missed while the connection is set up. If the WebSocket connection can't be established, the call is not placed and the request fails with a `422` error. `StreamUrl` is required when this is `true`.
     */
    public function withStreamEstablishBeforeCallOriginate(
        bool $streamEstablishBeforeCallOriginate
    ): self {
        $self = clone $this;
        $self['streamEstablishBeforeCallOriginate'] = $streamEstablishBeforeCallOriginate;

        return $self;
    }

    /**
     * Specifies which track should be streamed. Requires `StreamUrl`.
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
     * The destination WebSocket address where the call's media stream is delivered, for example `wss://www.example.com/websocket`. When set, a media stream is started on the outbound call. Required when any other `Stream*` parameter is set. Can't be combined with `SuperviseCallSid`.
     */
    public function withStreamURL(string $streamURL): self
    {
        $self = clone $this;
        $self['streamURL'] = $streamURL;

        return $self;
    }

    /**
     * The call control ID of the existing call to supervise. When provided, the created leg will be added to the specified call in supervising mode. Status callbacks and action callbacks will NOT be sent for the supervising leg.
     */
    public function withSuperviseCallSid(string $superviseCallSid): self
    {
        $self = clone $this;
        $self['superviseCallSid'] = $superviseCallSid;

        return $self;
    }

    /**
     * The supervising role for the new leg. Determines the audio behavior: barge (hear both sides), whisper (only hear supervisor), monitor (hear both sides but supervisor muted). Default: barge.
     *
     * @param SupervisingRole|value-of<SupervisingRole> $supervisingRole
     */
    public function withSupervisingRole(
        SupervisingRole|string $supervisingRole
    ): self {
        $self = clone $this;
        $self['supervisingRole'] = $supervisingRole;

        return $self;
    }

    /**
     * The maximum duration of the call in seconds. The minimum value is 30 and the maximum value is 14400 (4 hours). Default is 14400 seconds.
     */
    public function withTimeLimit(int $timeLimit): self
    {
        $self = clone $this;
        $self['timeLimit'] = $timeLimit;

        return $self;
    }

    /**
     * The number of seconds to wait for the called party to answer the call before the call is canceled. The minimum value is 5 and the maximum value is 120. Default is 30 seconds.
     */
    public function withTimeout(int $timeout): self
    {
        $self = clone $this;
        $self['timeout'] = $timeout;

        return $self;
    }

    /**
     * The phone number of the called party. Phone numbers are formatted with a `+` and country code.
     */
    public function withTo(string $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }

    /**
     * Whether to trim any leading and trailing silence from the recording. Defaults to `trim-silence`.
     *
     * @param Trim|value-of<Trim> $trim
     */
    public function withTrim(Trim|string $trim): self
    {
        $self = clone $this;
        $self['trim'] = $trim;

        return $self;
    }

    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * HTTP request type used for `Url`. The default value is inherited from TeXML Application setting.
     *
     * @param URLMethod|value-of<URLMethod> $urlMethod
     */
    public function withURLMethod(URLMethod|string $urlMethod): self
    {
        $self = clone $this;
        $self['urlMethod'] = $urlMethod;

        return $self;
    }
}
