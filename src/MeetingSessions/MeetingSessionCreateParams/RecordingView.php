<?php

declare(strict_types=1);

namespace Telnyx\MeetingSessions\MeetingSessionCreateParams;

/**
 * Recording layout while nobody is sharing a screen. Defaults to speaker_view. gallery_view_v2 is a Zoom grid that also draws a named tile for participants whose camera is off; Google Meet and Teams treat it as gallery_view and return it as gallery_view. audio_only records a Zoom meeting without video; Google Meet and Teams reject it with 422 unsupported_capability. speaker_view_no_sidebar applies to Google Meet and Teams and is ignored for Zoom. Accepted at creation only; does not enable recording by itself.
 */
enum RecordingView: string
{
    case SPEAKER_VIEW = 'speaker_view';

    case GALLERY_VIEW = 'gallery_view';

    case GALLERY_VIEW_V2 = 'gallery_view_v2';

    case AUDIO_ONLY = 'audio_only';

    case SPEAKER_VIEW_NO_SIDEBAR = 'speaker_view_no_sidebar';
}
