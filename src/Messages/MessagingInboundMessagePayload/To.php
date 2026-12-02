<?php

declare(strict_types=1);

namespace Telnyx\Messages\MessagingInboundMessagePayload;

use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;
use Telnyx\Core\Conversion\ListOf;
use Telnyx\Messages\MessagingInboundMessagePayload\To\RecipientList;

/**
 * Receiving address. SMS, MMS and RCS webhooks use an array of recipients. RCS recipients are identified by agent_id and agent_name. WhatsApp webhooks use one E.164 phone number.
 *
 * @phpstan-import-type RecipientListShape from \Telnyx\Messages\MessagingInboundMessagePayload\To\RecipientList
 *
 * @phpstan-type ToVariants = string|list<RecipientList>
 * @phpstan-type ToShape = ToVariants|list<RecipientListShape>
 */
final class To implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [new ListOf(RecipientList::class), 'string'];
    }
}
