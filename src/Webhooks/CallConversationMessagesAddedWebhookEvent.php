<?php

declare(strict_types=1);

namespace Telnyx\Webhooks;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Webhooks\CallConversationMessagesAddedWebhookEvent\Data;

/**
 * @phpstan-import-type DataShape from \Telnyx\Webhooks\CallConversationMessagesAddedWebhookEvent\Data
 *
 * @phpstan-type CallConversationMessagesAddedWebhookEventShape = array{
 *   data?: null|Data|DataShape
 * }
 */
final class CallConversationMessagesAddedWebhookEvent implements BaseModel
{
    /** @use SdkModel<CallConversationMessagesAddedWebhookEventShape> */
    use SdkModel;

    /**
     * Sent once per conversation turn with the messages added since the previous one, when the AI assistant has `telephony_settings.send_conversation_message_events` enabled. A lighter alternative to `call.ai_gather.message_history_updated`, which carries the full history each time.
     */
    #[Optional]
    public ?Data $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Data|DataShape|null $data
     */
    public static function with(Data|array|null $data = null): self
    {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * Sent once per conversation turn with the messages added since the previous one, when the AI assistant has `telephony_settings.send_conversation_message_events` enabled. A lighter alternative to `call.ai_gather.message_history_updated`, which carries the full history each time.
     *
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
