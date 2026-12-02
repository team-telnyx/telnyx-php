<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements\GuardrailStatement;

/**
 * Identifies the type of the resource.
 */
enum RecordType: string
{
    case IAM_GUARDRAIL_STATEMENT = 'iam_guardrail_statement';
}
