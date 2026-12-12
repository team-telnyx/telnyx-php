<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings\Actions\ActionApplyTemplateResponse\Data\Step1;

enum Status: string
{
    case SUCCEEDED = 'succeeded';

    case FAILED = 'failed';

    case SKIPPED = 'skipped';
}
