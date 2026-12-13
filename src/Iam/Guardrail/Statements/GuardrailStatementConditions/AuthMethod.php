<?php

declare(strict_types=1);

namespace Telnyx\Iam\Guardrail\Statements\GuardrailStatementConditions;

enum AuthMethod: string
{
    case V2_API_KEY = 'v2_api_key';
}
