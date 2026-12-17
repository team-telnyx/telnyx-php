<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\Assistant;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\CameraImage\MeetingSessionCameraImageBase64Source;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\CameraImage\MeetingSessionCameraImageURLSource;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\Days;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\DeleteAt;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention\Hours;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingScreenshareParticipants;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingView;
use Telnyx\MeetingSessions\MeetingSessionCreateParams\SignIn;
use Telnyx\MeetingSessions\MeetingSessionDeleteRecordingMediaResponse;
use Telnyx\MeetingSessions\MeetingSessionDeleteTranscriptResponse;
use Telnyx\MeetingSessions\MeetingSessionGetEventsResponse;
use Telnyx\MeetingSessions\MeetingSessionGetMeetingResponse;
use Telnyx\MeetingSessions\MeetingSessionGetRecordingsResponse;
use Telnyx\MeetingSessions\MeetingSessionGetTranscriptResponse;
use Telnyx\MeetingSessions\MeetingSessionLeavePolicy;
use Telnyx\MeetingSessions\MeetingSessionListParams\Status;
use Telnyx\MeetingSessions\MeetingSessionListResponse;
use Telnyx\MeetingSessions\MeetingSessionRecordingDestination;
use Telnyx\MeetingSessions\MeetingSessionResponse;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type AssistantShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\Assistant
 * @phpstan-import-type CameraImageShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\CameraImage
 * @phpstan-import-type MeetingSessionLeavePolicyShape from \Telnyx\MeetingSessions\MeetingSessionLeavePolicy
 * @phpstan-import-type MeetingSessionRecordingDestinationShape from \Telnyx\MeetingSessions\MeetingSessionRecordingDestination
 * @phpstan-import-type RecordingRetentionShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\RecordingRetention
 * @phpstan-import-type SignInShape from \Telnyx\MeetingSessions\MeetingSessionCreateParams\SignIn
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface MeetingSessionsContract
{
    /**
     * @api
     *
     * @param string $meetingURL the meeting URL the bot should join
     * @param Assistant|AssistantShape $assistant Attach a Telnyx AI Assistant owned by the authenticated account. Supply its ID and optional conversation settings. Unknown fields are rejected.
     * @param bool $bargeIn When enabled, a human participant `speech_on` event interrupts and stops the current bot audio; it does not bypass admission or initiate speech. Assistant sessions reject `barge_in: true`.
     * @param string $botName Display name for the bot in the meeting. Defaults to "Meeting Bot". Must contain at least one non-whitespace character.
     * @param CameraImageShape $cameraImage Not supported for Google Meet and Teams joins (422 unsupported_capability). Write-only static camera-tile image for this session, not an account or participant profile photo. Supply exactly one JPEG source. When effective, the image is used as the bot's static camera/video output; presentation varies by meeting platform and recording configuration and is not guaranteed in recordings. An attached assistant or avatar takes precedence, so this input is ignored and a URL source is not fetched.
     * @param string $chatOnEnter A message the bot posts to the meeting's chat as soon as it becomes active — typically a recording disclosure. Delivered at most once. Independent of `speak_on_enter`: both may be set, and the chat message posts first because it does not wait for text-to-speech or avatar startup. Rejected with 422 `unsupported_capability` on platforms without meeting chat. For Google Meet and Teams, text must be nonblank, at most 4096 UTF-8 bytes, with no control characters except tabs and line breaks. Counts toward the 1000-chat-request session limit.
     * @param string $idempotencyKey Use a unique key per intended join and reuse the same key and request on retries. Reusing a key with a different join configuration or meeting URL can return 409 invalid_state. Always retry with the original request.
     * @param \DateTimeInterface $joinAt Future ISO-8601 join timestamp including timezone. Google Meet and Teams accept dates at most three years ahead. Omit for an immediate join. Assistant sessions created through this endpoint must join immediately.
     * @param MeetingSessionLeavePolicy|MeetingSessionLeavePolicyShape $leavePolicy Automatic departure settings for Google Meet and Teams. Omitted fields use the default behavior. Set at creation; cannot be changed later. Zoom ignores this policy.
     * @param array<string,mixed> $metadata Arbitrary key-value metadata attached to the session. The serialized JSON representation must not exceed 16384 characters at runtime.
     * @param bool $recording Google Meet and Teams: defaults to true when recording_export is supplied and false otherwise. True requires recording_export.bucket; false cannot be combined with recording_export. Zoom: defaults to true, and the recording is held by the Meeting service; false disables the saved recording, and recording_export is ignored. Fixed at creation, with no pause/resume action.
     * @param MeetingSessionRecordingDestination|MeetingSessionRecordingDestinationShape $recordingExport Customer-owned Telnyx Storage destination for recording exports. Uses the authenticated organization and user; do not supply credentials, region, organization ID or object key.
     * @param RecordingRetentionShape $recordingRetention Deletes the recording automatically. Supply exactly one of hours, days, or delete_at. Requires recording to be enabled: on Google Meet and Teams that means recording_export.bucket, and recording: false with a retention policy is rejected with 400. On Zoom the recording held by the Meeting service is deleted; that recording is removed after 167 hours at the latest, so a longer policy does not keep it longer. Fixed at creation. Only the recording is deleted; the session, transcript, events, and artifacts are kept. Returns 503 not_configured when automatic deletion is unavailable.
     * @param RecordingScreenshareParticipants|value-of<RecordingScreenshareParticipants> $recordingScreenshareParticipants Where participant video goes in the recording while a screen is shared, on Google Meet, Teams, and Zoom. overlap (default) keeps the default layout, in which participant video can cover part of the shared screen. beside places participant video in a column next to the shared screen. hide records the shared screen alone. When nobody is sharing, the frame follows recording_view. Accepted at creation only; does not enable recording by itself.
     * @param RecordingView|value-of<RecordingView> $recordingView Recording layout while nobody is sharing a screen. Defaults to speaker_view. gallery_view_v2 is a Zoom grid that also draws a named tile for participants whose camera is off; Google Meet and Teams treat it as gallery_view and return it as gallery_view. audio_only records a Zoom meeting without video; Google Meet and Teams reject it with 422 unsupported_capability. speaker_view_no_sidebar applies to Google Meet and Teams and is ignored for Zoom. Accepted at creation only; does not enable recording by itself.
     * @param SignIn|SignInShape $signIn Join as one of the accounts in a login group owned by the authenticated account, instead of as an anonymous guest. Google Meet and Teams only. The bot uses the account's own display name and picture; `bot_name` is not shown. A signed-in bot never falls back to joining as a guest: when its sign-in fails, the session fails with `failure_reason` `join_failed`. See [Signed-in bots](/docs/meeting/join-meeting/signed-in-bots).
     * @param string $speakOnEnter Text the bot speaks after joining. Available for sessions without a digital avatar. With an AI Assistant, the greeting waits until the assistant is connected. Rejected with 400 invalid_request when assistant.avatar is true.
     * @param bool $summarizeOnEnd if true, generate a summary artifact when the session ends
     * @param string $voice Session-default voice identifier used for `speak_on_enter` and ordinary speak actions. A voice supplied on an individual speak action overrides this default for that utterance. With an assistant attached, its conversational voice remains configured on the assistant.
     * @param string $webhookURL HTTPS endpoint to receive session lifecycle callbacks. Static validation requires HTTPS, rejects embedded credentials and blocked hosts, and enforces egress policy. Validation makes no network request to the endpoint.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $meetingURL,
        Assistant|array|null $assistant = null,
        bool $bargeIn = false,
        ?string $botName = null,
        MeetingSessionCameraImageBase64Source|array|MeetingSessionCameraImageURLSource|null $cameraImage = null,
        ?string $chatOnEnter = null,
        ?string $idempotencyKey = null,
        ?\DateTimeInterface $joinAt = null,
        MeetingSessionLeavePolicy|array|null $leavePolicy = null,
        ?array $metadata = null,
        ?bool $recording = null,
        MeetingSessionRecordingDestination|array|null $recordingExport = null,
        Hours|array|Days|DeleteAt|null $recordingRetention = null,
        RecordingScreenshareParticipants|string $recordingScreenshareParticipants = 'overlap',
        RecordingView|string $recordingView = 'speaker_view',
        SignIn|array|null $signIn = null,
        ?string $speakOnEnter = null,
        bool $summarizeOnEnd = false,
        ?string $voice = null,
        ?string $webhookURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): MeetingSessionResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingSessionResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param string $botName Updated display name for the bot. Must contain at least one non-whitespace character.
     * @param \DateTimeInterface $joinAt ISO-8601 timestamp for the bot to join. May be updated to reschedule.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?string $botName = null,
        ?\DateTimeInterface $joinAt = null,
        RequestOptions|array|null $requestOptions = null,
    ): MeetingSessionResponse;

    /**
     * @api
     *
     * @param Status|value-of<Status> $status filter meeting sessions by current status
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        Status|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): MeetingSessionListResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingSessionResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteRecordingMedia(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingSessionDeleteRecordingMediaResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteTranscript(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingSessionDeleteTranscriptResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param int $after return results with a cursor position after this value
     * @param int $limit maximum number of results to return per page
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveEvents(
        string $id,
        int $after = 0,
        int $limit = 100,
        RequestOptions|array|null $requestOptions = null,
    ): MeetingSessionGetEventsResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveMeeting(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingSessionGetMeetingResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRecordings(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): MeetingSessionGetRecordingsResponse;

    /**
     * @api
     *
     * @param string $id unique identifier for the meeting session
     * @param int $after return results with a cursor position after this value
     * @param int $limit maximum number of results to return per page
     * @param int $waitSeconds Long-poll duration in seconds. The server holds the connection open for up to this many seconds, waiting for new or updated results before returning an empty response. Set to 0 for an immediate response.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveTranscript(
        string $id,
        int $after = 0,
        int $limit = 100,
        int $waitSeconds = 0,
        RequestOptions|array|null $requestOptions = null,
    ): MeetingSessionGetTranscriptResponse;
}
