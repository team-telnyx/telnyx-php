<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations\UpdateCommunitySttEngineRequest;

enum SupportedEncoding: string
{
    case LINEAR16 = 'linear16';

    case LINEAR32 = 'linear32';

    case MULAW = 'mulaw';

    case ALAW = 'alaw';

    case OPUS = 'opus';

    case AMR_NB = 'amr_nb';

    case SPEEX = 'speex';
}
