<?php

declare(strict_types=1);

namespace Telnyx\AI\OpenAI\Chat\ChatCreateCompletionParams;

/**
 * Controls the reasoning effort for models that support it. When set, the model spends more or less compute on internal reasoning before generating its response. Supported values: none, minimal, low, medium, high, xhigh, max. Not all models support all values; each model's accepted set is returned as `supported_reasoning_efforts` in the model list. An unsupported value is rejected with a 400 error naming the value and the supported set. When omitted, reasoning models use their default effort level. On the Responses API the same control is `reasoning.effort`.
 */
enum ReasoningEffort: string
{
    case NONE = 'none';

    case MINIMAL = 'minimal';

    case LOW = 'low';

    case MEDIUM = 'medium';

    case HIGH = 'high';

    case XHIGH = 'xhigh';

    case MAX = 'max';
}
