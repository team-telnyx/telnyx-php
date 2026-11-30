<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams;

/**
 * Where participant video goes in the recording while a screen is shared, on Google Meet, Teams, and Zoom. overlap (default) keeps the default layout, in which participant video can cover part of the shared screen. beside places participant video in a column next to the shared screen. hide records the shared screen alone. When nobody is sharing, the frame follows recording_view. Accepted at creation only; does not enable recording by itself.
 */
enum RecordingScreenshareParticipants: string
{
    case OVERLAP = 'overlap';

    case BESIDE = 'beside';

    case HIDE = 'hide';
}
