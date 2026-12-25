<?php

declare(strict_types=1);

namespace Telnyx\Services\Conferences;

use Telnyx\AzureVoiceSettings;
use Telnyx\Calls\Actions\AwsVoiceSettings;
use Telnyx\Calls\Actions\ElevenLabsVoiceSettings;
use Telnyx\Calls\Actions\SonioxVoiceSettings;
use Telnyx\Calls\Actions\TelnyxVoiceSettings;
use Telnyx\Client;
use Telnyx\Conferences\Actions\ActionEndConferenceResponse;
use Telnyx\Conferences\Actions\ActionGatherDtmfAudioResponse;
use Telnyx\Conferences\Actions\ActionHoldResponse;
use Telnyx\Conferences\Actions\ActionJoinParams\BeepEnabled;
use Telnyx\Conferences\Actions\ActionJoinResponse;
use Telnyx\Conferences\Actions\ActionLeaveResponse;
use Telnyx\Conferences\Actions\ActionMuteResponse;
use Telnyx\Conferences\Actions\ActionPlayResponse;
use Telnyx\Conferences\Actions\ActionRecordPauseResponse;
use Telnyx\Conferences\Actions\ActionRecordResumeResponse;
use Telnyx\Conferences\Actions\ActionRecordStartParams\Channels;
use Telnyx\Conferences\Actions\ActionRecordStartParams\Format;
use Telnyx\Conferences\Actions\ActionRecordStartParams\Redaction;
use Telnyx\Conferences\Actions\ActionRecordStartParams\Trim;
use Telnyx\Conferences\Actions\ActionRecordStartResponse;
use Telnyx\Conferences\Actions\ActionRecordStopResponse;
use Telnyx\Conferences\Actions\ActionSendDtmfResponse;
use Telnyx\Conferences\Actions\ActionSpeakParams\Language;
use Telnyx\Conferences\Actions\ActionSpeakParams\PayloadType;
use Telnyx\Conferences\Actions\ActionSpeakResponse;
use Telnyx\Conferences\Actions\ActionStopResponse;
use Telnyx\Conferences\Actions\ActionUnholdResponse;
use Telnyx\Conferences\Actions\ActionUnmuteResponse;
use Telnyx\Conferences\Actions\ActionUpdateParams\SupervisorRole;
use Telnyx\Conferences\Actions\ActionUpdateResponse;
use Telnyx\Conferences\Actions\ConferenceRegion;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\InworldVoiceSettings;
use Telnyx\MinimaxVoiceSettings;
use Telnyx\RequestOptions;
use Telnyx\ResembleVoiceSettings;
use Telnyx\ServiceContracts\Conferences\ActionsContract;
use Telnyx\XaiVoiceSettings;

/**
 * Conference command operations.
 *
 * @phpstan-import-type LoopcountShape from \Telnyx\Calls\Actions\Loopcount
 * @phpstan-import-type VoiceSettingsShape from \Telnyx\Conferences\Actions\ActionSpeakParams\VoiceSettings
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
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
     * Update conference participant supervisor_role
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param SupervisorRole|value-of<SupervisorRole> $supervisorRole Sets the participant as a supervisor for the conference. A conference can have multiple supervisors. "barge" means the supervisor enters the conference as a normal participant. This is the same as "none". "monitor" means the supervisor is muted but can hear all participants. "whisper" means that only the specified "whisper_call_control_ids" can hear the supervisor. Defaults to "none".
     * @param string $commandID Use this field to avoid execution of duplicate commands. Telnyx will ignore subsequent commands with the same `command_id` as one that has already been executed.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param list<string> $whisperCallControlIDs Array of unique call_control_ids the supervisor can whisper to. If none provided, the supervisor will join the conference as a monitoring participant only.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $callControlID,
        SupervisorRole|string $supervisorRole,
        ?string $commandID = null,
        ConferenceRegion|string|null $region = null,
        ?array $whisperCallControlIDs = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionUpdateResponse {
        $params = array_filter(
            [
                'callControlID' => $callControlID,
                'supervisorRole' => $supervisorRole,
                'commandID' => $commandID ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
                'whisperCallControlIDs' => $whisperCallControlIDs ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * End a conference and terminate all active participants.
     *
     * @param string $id uniquely identifies the conference
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same conference.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function endConference(
        string $id,
        ?string $commandID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionEndConferenceResponse {
        $params = array_filter(
            ['commandID' => $commandID ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->endConference($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Play an audio file to a specific conference participant and gather DTMF input.
     *
     * @param string $id uniquely identifies the conference
     * @param string $callControlID unique identifier and token for controlling the call leg that will receive the gather prompt
     * @param string $audioURL The URL of the audio file to play as the gather prompt. Must be WAV or MP3 format.
     * @param string $clientState Use this field to add state to every subsequent webhook. Must be a valid Base-64 encoded string.
     * @param string $gatherID Identifier for this gather command. Will be included in the gather ended webhook. Maximum 100 characters.
     * @param int $initialTimeoutMillis duration in milliseconds to wait for the first digit before timing out
     * @param int $interDigitTimeoutMillis duration in milliseconds to wait between digits
     * @param string $invalidAudioURL URL of audio file to play when invalid input is received
     * @param string $invalidMediaName name of media file to play when invalid input is received
     * @param int $maximumDigits maximum number of digits to gather
     * @param int $maximumTries maximum number of times to play the prompt if no input is received
     * @param string $mediaName the name of the media file uploaded to the Media Storage API to play as the gather prompt
     * @param int $minimumDigits minimum number of digits to gather
     * @param bool $stopPlaybackOnDtmf whether to stop the audio playback when a DTMF digit is received
     * @param string $terminatingDigit Digit that terminates gathering. Set to an empty string to disable the terminating digit entirely, so that a digit such as `#` can be collected as input per `valid_digits`.
     * @param int $timeoutMillis duration in milliseconds to wait for input before timing out
     * @param string $validDigits Digits that are valid for gathering. All other digits will be ignored.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function gatherDtmfAudio(
        string $id,
        string $callControlID,
        ?string $audioURL = null,
        ?string $clientState = null,
        ?string $gatherID = null,
        ?int $initialTimeoutMillis = null,
        int $interDigitTimeoutMillis = 5000,
        ?string $invalidAudioURL = null,
        ?string $invalidMediaName = null,
        int $maximumDigits = 128,
        int $maximumTries = 3,
        ?string $mediaName = null,
        int $minimumDigits = 1,
        bool $stopPlaybackOnDtmf = true,
        string $terminatingDigit = '#',
        int $timeoutMillis = 60000,
        string $validDigits = '0123456789#*',
        RequestOptions|array|null $requestOptions = null,
    ): ActionGatherDtmfAudioResponse {
        $params = array_filter(
            [
                'callControlID' => $callControlID,
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'gatherID' => $gatherID ?? Omitted::VALUE,
                'initialTimeoutMillis' => $initialTimeoutMillis ?? Omitted::VALUE,
                'interDigitTimeoutMillis' => $interDigitTimeoutMillis,
                'invalidAudioURL' => $invalidAudioURL ?? Omitted::VALUE,
                'invalidMediaName' => $invalidMediaName ?? Omitted::VALUE,
                'maximumDigits' => $maximumDigits,
                'maximumTries' => $maximumTries,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'minimumDigits' => $minimumDigits,
                'stopPlaybackOnDtmf' => $stopPlaybackOnDtmf,
                'terminatingDigit' => $terminatingDigit,
                'timeoutMillis' => $timeoutMillis,
                'validDigits' => $validDigits,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->gatherDtmfAudio($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Hold a list of participants in a conference call
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param string $audioURL The URL of a file to be played to the participants when they are put on hold. media_name and audio_url cannot be used together in one request.
     * @param list<string> $callControlIDs List of unique identifiers and tokens for controlling the call. When empty all participants will be placed on hold.
     * @param string $mediaName The media_name of a file to be played to the participants when they are put on hold. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function hold(
        string $id,
        ?string $audioURL = null,
        ?array $callControlIDs = null,
        ?string $mediaName = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionHoldResponse {
        $params = array_filter(
            [
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->hold($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Join an existing call leg to a conference. Issue the Join Conference command with the conference ID in the path and the `call_control_id` of the leg you wish to join to the conference as an attribute. The conference can have up to a certain amount of active participants, as set by the `max_participants` parameter in conference creation request.
     *
     * **Expected Webhooks:**
     *
     * - `conference.participant.joined`
     * - `conference.participant.left`
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param BeepEnabled|value-of<BeepEnabled> $beepEnabled Whether a beep sound should be played when the participant joins and/or leaves the conference. Can be used to override the conference-level setting.
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string. Please note that the client_state will be updated for the participient call leg and the change will not affect conferencing webhooks unless the participient is the owner of the conference.
     * @param string $commandID Use this field to avoid execution of duplicate commands. Telnyx will ignore subsequent commands with the same `command_id` as one that has already been executed.
     * @param bool $endConferenceOnExit Whether the conference should end and all remaining participants be hung up after the participant leaves the conference. Defaults to "false".
     * @param bool $hold Whether the participant should be put on hold immediately after joining the conference. Defaults to "false".
     * @param string $holdAudioURL The URL of a file to be played to the participant when they are put on hold after joining the conference. hold_media_name and hold_audio_url cannot be used together in one request. Takes effect only when "start_conference_on_create" is set to "false". This property takes effect only if "hold" is set to "true".
     * @param string $holdMediaName The media_name of a file to be played to the participant when they are put on hold after joining the conference. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file. Takes effect only when "start_conference_on_create" is set to "false". This property takes effect only if "hold" is set to "true".
     * @param bool $mute Whether the participant should be muted immediately after joining the conference. Defaults to "false".
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param bool $softEndConferenceOnExit Whether the conference should end after the participant leaves the conference. NOTE this doesn't hang up the other participants. Defaults to "false".
     * @param bool $startConferenceOnEnter Whether the conference should be started after the participant joins the conference. Defaults to "false".
     * @param \Telnyx\Conferences\Actions\ActionJoinParams\SupervisorRole|value-of<\Telnyx\Conferences\Actions\ActionJoinParams\SupervisorRole> $supervisorRole Sets the joining participant as a supervisor for the conference. A conference can have multiple supervisors. "barge" means the supervisor enters the conference as a normal participant. This is the same as "none". "monitor" means the supervisor is muted but can hear all participants. "whisper" means that only the specified "whisper_call_control_ids" can hear the supervisor. Defaults to "none".
     * @param list<string> $whisperCallControlIDs Array of unique call_control_ids the joining supervisor can whisper to. If none provided, the supervisor will join the conference as a monitoring participant only.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function join(
        string $id,
        string $callControlID,
        BeepEnabled|string|null $beepEnabled = null,
        ?string $clientState = null,
        ?string $commandID = null,
        ?bool $endConferenceOnExit = null,
        ?bool $hold = null,
        ?string $holdAudioURL = null,
        ?string $holdMediaName = null,
        ?bool $mute = null,
        ConferenceRegion|string|null $region = null,
        ?bool $softEndConferenceOnExit = null,
        ?bool $startConferenceOnEnter = null,
        \Telnyx\Conferences\Actions\ActionJoinParams\SupervisorRole|string|null $supervisorRole = null,
        ?array $whisperCallControlIDs = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionJoinResponse {
        $params = array_filter(
            [
                'callControlID' => $callControlID,
                'beepEnabled' => $beepEnabled ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'endConferenceOnExit' => $endConferenceOnExit ?? Omitted::VALUE,
                'hold' => $hold ?? Omitted::VALUE,
                'holdAudioURL' => $holdAudioURL ?? Omitted::VALUE,
                'holdMediaName' => $holdMediaName ?? Omitted::VALUE,
                'mute' => $mute ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
                'softEndConferenceOnExit' => $softEndConferenceOnExit ?? Omitted::VALUE,
                'startConferenceOnEnter' => $startConferenceOnEnter ?? Omitted::VALUE,
                'supervisorRole' => $supervisorRole ?? Omitted::VALUE,
                'whisperCallControlIDs' => $whisperCallControlIDs ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->join($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes a call leg from a conference and moves it back to parked state.
     *
     * **Expected Webhooks:**
     *
     * - `conference.participant.left`
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param string $callControlID Unique identifier and token for controlling the call
     * @param \Telnyx\Conferences\Actions\ActionLeaveParams\BeepEnabled|value-of<\Telnyx\Conferences\Actions\ActionLeaveParams\BeepEnabled> $beepEnabled Whether a beep sound should be played when the participant leaves the conference. Can be used to override the conference-level setting.
     * @param string $commandID Use this field to avoid execution of duplicate commands. Telnyx will ignore subsequent commands with the same `command_id` as one that has already been executed.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function leave(
        string $id,
        string $callControlID,
        \Telnyx\Conferences\Actions\ActionLeaveParams\BeepEnabled|string|null $beepEnabled = null,
        ?string $commandID = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionLeaveResponse {
        $params = array_filter(
            [
                'callControlID' => $callControlID,
                'beepEnabled' => $beepEnabled ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->leave($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Mute a list of participants in a conference call
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param list<string> $callControlIDs Array of unique identifiers and tokens for controlling the call. When empty all participants will be muted.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function mute(
        string $id,
        ?array $callControlIDs = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionMuteResponse {
        $params = array_filter(
            [
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->mute($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Play audio to all or some participants on a conference call.
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param string $audioURL The URL of a file to be played back in the conference. media_name and audio_url cannot be used together in one request.
     * @param list<string> $callControlIDs List of call control ids identifying participants the audio file should be played to. If not given, the audio file will be played to the entire conference.
     * @param LoopcountShape $loop The number of times the audio file should be played. If supplied, the value must be an integer between 1 and 100, or the special string `infinity` for an endless loop.
     * @param string $mediaName The media_name of a file to be played back in the conference. The media_name must point to a file previously uploaded to api.telnyx.com/v2/media by the same user/organization. The file must either be a WAV or MP3 file.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function play(
        string $id,
        ?string $audioURL = null,
        ?array $callControlIDs = null,
        string|int|null $loop = null,
        ?string $mediaName = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionPlayResponse {
        $params = array_filter(
            [
                'audioURL' => $audioURL ?? Omitted::VALUE,
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'loop' => $loop ?? Omitted::VALUE,
                'mediaName' => $mediaName ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->play($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Pauses the active recording of the specified conference. Resume it later with the record_resume action.
     *
     * @param string $id Specifies the conference by id or name
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $recordingID use this field to pause specific recording
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function recordPause(
        string $id,
        ?string $commandID = null,
        ?string $recordingID = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionRecordPauseResponse {
        $params = array_filter(
            [
                'commandID' => $commandID ?? Omitted::VALUE,
                'recordingID' => $recordingID ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->recordPause($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Resumes a previously paused recording of the specified conference, continuing capture from the point it was paused.
     *
     * @param string $id Specifies the conference by id or name
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $recordingID use this field to resume specific recording
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function recordResume(
        string $id,
        ?string $commandID = null,
        ?string $recordingID = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionRecordResumeResponse {
        $params = array_filter(
            [
                'commandID' => $commandID ?? Omitted::VALUE,
                'recordingID' => $recordingID ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->recordResume($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start recording the conference. Recording will stop on conference end, or via the Stop Recording command.
     *
     * **Expected Webhooks:**
     *
     * - `conference.recording.saved`
     *
     * @param string $id Specifies the conference to record by id or name
     * @param Format|value-of<Format> $format The audio file format used when storing the conference recording. Can be either `mp3` or `wav`.
     * @param Channels|value-of<Channels> $channels when `dual`, final audio file will be stereo recorded with the conference creator on the first channel, and the rest on the second channel
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `conference_id`.
     * @param string $customFileName The custom recording file name to be used instead of the default `call_leg_id`. Telnyx will still add a Unix timestamp suffix.
     * @param bool $playBeep if enabled, a beep sound will be played at the start of a recording
     * @param list<Redaction|value-of<Redaction>> $redaction Silences spoken details of the given kinds in the recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). Redaction works on English speech only. Redacted recordings are charged at the Deepgram speech-to-text rate.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param Trim|value-of<Trim> $trim when set to `trim-silence`, silence will be removed from the beginning and end of the recording
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function recordStart(
        string $id,
        Format|string $format,
        Channels|string $channels = 'single',
        ?string $commandID = null,
        ?string $customFileName = null,
        ?bool $playBeep = null,
        ?array $redaction = null,
        ConferenceRegion|string|null $region = null,
        Trim|string|null $trim = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionRecordStartResponse {
        $params = array_filter(
            [
                'format' => $format,
                'channels' => $channels,
                'commandID' => $commandID ?? Omitted::VALUE,
                'customFileName' => $customFileName ?? Omitted::VALUE,
                'playBeep' => $playBeep ?? Omitted::VALUE,
                'redaction' => $redaction ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
                'trim' => $trim ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->recordStart($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop recording the conference.
     *
     * **Expected Webhooks:**
     *
     * - `conference.recording.saved`
     *
     * @param string $id Specifies the conference to stop the recording for by id or name
     * @param string $clientState Use this field to add state to every subsequent webhook. It must be a valid Base-64 encoded string.
     * @param string $commandID Use this field to avoid duplicate commands. Telnyx will ignore any command with the same `command_id` for the same `call_control_id`.
     * @param string $recordingID uniquely identifies the resource
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function recordStop(
        string $id,
        ?string $clientState = null,
        ?string $commandID = null,
        ?string $recordingID = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionRecordStopResponse {
        $params = array_filter(
            [
                'clientState' => $clientState ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'recordingID' => $recordingID ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->recordStop($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Send DTMF tones to one or more conference participants.
     *
     * @param string $id uniquely identifies the conference
     * @param string $digits DTMF digits to send. Valid characters: 0-9, A-D, *, #, w (0.5s pause), W (1s pause).
     * @param list<string> $callControlIDs Array of participant call control IDs to send DTMF to. When empty, DTMF will be sent to all participants.
     * @param string $clientState Use this field to add state to every subsequent webhook. Must be a valid Base-64 encoded string.
     * @param int $durationMillis duration of each DTMF digit in milliseconds
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function sendDtmf(
        string $id,
        string $digits,
        ?array $callControlIDs = null,
        ?string $clientState = null,
        int $durationMillis = 250,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSendDtmfResponse {
        $params = array_filter(
            [
                'digits' => $digits,
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'clientState' => $clientState ?? Omitted::VALUE,
                'durationMillis' => $durationMillis,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->sendDtmf($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Convert text to speech and play it to all or some participants.
     *
     * @param string $id Specifies the conference by id or name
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
     * @param list<string> $callControlIDs Call Control IDs of participants who will hear the spoken text. When empty all participants will hear the spoken text.
     * @param string $commandID Use this field to avoid execution of duplicate commands. Telnyx will ignore subsequent commands with the same `command_id` as one that has already been executed.
     * @param Language|value-of<Language> $language The language you want spoken. This parameter is ignored when a `Polly.*` voice is specified.
     * @param PayloadType|value-of<PayloadType> $payloadType The type of the provided payload. The payload can either be plain text, or Speech Synthesis Markup Language (SSML).
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param VoiceSettingsShape $voiceSettings The settings associated with the voice selected
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function speak(
        string $id,
        string $payload,
        string $voice,
        ?array $callControlIDs = null,
        ?string $commandID = null,
        Language|string|null $language = null,
        PayloadType|string $payloadType = 'text',
        ConferenceRegion|string|null $region = null,
        ElevenLabsVoiceSettings|array|TelnyxVoiceSettings|AwsVoiceSettings|MinimaxVoiceSettings|AzureVoiceSettings|ResembleVoiceSettings|InworldVoiceSettings|XaiVoiceSettings|SonioxVoiceSettings|null $voiceSettings = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionSpeakResponse {
        $params = array_filter(
            [
                'payload' => $payload,
                'voice' => $voice,
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'commandID' => $commandID ?? Omitted::VALUE,
                'language' => $language ?? Omitted::VALUE,
                'payloadType' => $payloadType,
                'region' => $region ?? Omitted::VALUE,
                'voiceSettings' => $voiceSettings ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->speak($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop audio being played to all or some participants on a conference call.
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param list<string> $callControlIDs List of call control ids identifying participants the audio file should stop be played to. If not given, the audio will be stoped to the entire conference.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function stop(
        string $id,
        ?array $callControlIDs = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionStopResponse {
        $params = array_filter(
            [
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->stop($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Unhold a list of participants in a conference call
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param list<string> $callControlIDs List of unique identifiers and tokens for controlling the call. Enter each call control ID to be unheld.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unhold(
        string $id,
        array $callControlIDs,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionUnholdResponse {
        $params = array_filter(
            [
                'callControlIDs' => $callControlIDs,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->unhold($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Unmute a list of participants in a conference call
     *
     * @param string $id Uniquely identifies the conference by id or name
     * @param list<string> $callControlIDs List of unique identifiers and tokens for controlling the call. Enter each call control ID to be unmuted. When empty all participants will be unmuted.
     * @param ConferenceRegion|value-of<ConferenceRegion> $region Region where the conference data is located. Defaults to the region defined in user's data locality settings (Europe or US).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unmute(
        string $id,
        ?array $callControlIDs = null,
        ConferenceRegion|string|null $region = null,
        RequestOptions|array|null $requestOptions = null,
    ): ActionUnmuteResponse {
        $params = array_filter(
            [
                'callControlIDs' => $callControlIDs ?? Omitted::VALUE,
                'region' => $region ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->unmute($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
