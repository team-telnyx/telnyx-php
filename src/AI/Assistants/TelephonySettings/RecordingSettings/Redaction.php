<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\TelephonySettings\RecordingSettings;

enum Redaction: string
{
    case PCI = 'pci';

    case PII = 'pii';

    case PHI = 'phi';
}
