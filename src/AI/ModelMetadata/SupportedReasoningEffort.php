<?php

declare(strict_types=1);

namespace Telnyx\AI\ModelMetadata;

enum SupportedReasoningEffort: string
{
    case NONE = 'none';

    case MINIMAL = 'minimal';

    case LOW = 'low';

    case MEDIUM = 'medium';

    case HIGH = 'high';

    case XHIGH = 'xhigh';

    case MAX = 'max';
}
