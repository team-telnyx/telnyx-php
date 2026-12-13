<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\CallAIGatherMessageHistoryUpdated\Payload;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Webhooks\CallAIGatherMessageHistoryUpdated\Payload\MessageHistory\Role;
use Telnyx\Webhooks\CallAIGatherMessageHistoryUpdated\Payload\MessageHistory\ToolCall;

/**
 * @phpstan-import-type ToolCallShape from \Telnyx\Webhooks\CallAIGatherMessageHistoryUpdated\Payload\MessageHistory\ToolCall
 *
 * @phpstan-type MessageHistoryShape = array{
 *   content?: string|null,
 *   metadata?: array<string,mixed>|null,
 *   role?: null|Role|value-of<Role>,
 *   toolCallID?: string|null,
 *   toolCalls?: list<ToolCall|ToolCallShape>|null,
 * }
 */
final class MessageHistory implements BaseModel
{
    /** @use SdkModel<MessageHistoryShape> */
    use SdkModel;

    /**
     * The content of the message. Absent on an assistant message that only calls tools.
     */
    #[Optional]
    public ?string $content;

    /**
     * Per-message details such as the speech-to-text model or latency measurements. Informational: its keys are not a stable contract.
     *
     * @var array<string,mixed>|null $metadata
     */
    #[Optional(map: 'mixed')]
    public ?array $metadata;

    /**
     * The role of the message sender. `tool` entries are the results of tools the assistant called.
     *
     * @var value-of<Role>|null $role
     */
    #[Optional(enum: Role::class)]
    public ?string $role;

    /**
     * The `id` of the tool call this message answers. Only present on `tool` messages.
     */
    #[Optional('tool_call_id')]
    public ?string $toolCallID;

    /**
     * Tools the assistant called. Only present on `assistant` messages that call tools.
     *
     * @var list<ToolCall>|null $toolCalls
     */
    #[Optional('tool_calls', list: ToolCall::class)]
    public ?array $toolCalls;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param array<string,mixed>|null $metadata
     * @param Role|value-of<Role>|null $role
     * @param list<ToolCall|ToolCallShape>|null $toolCalls
     */
    public static function with(
        ?string $content = null,
        ?array $metadata = null,
        Role|string|null $role = null,
        ?string $toolCallID = null,
        ?array $toolCalls = null,
    ): self {
        $self = new self;

        null !== $content && $self['content'] = $content;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $role && $self['role'] = $role;
        null !== $toolCallID && $self['toolCallID'] = $toolCallID;
        null !== $toolCalls && $self['toolCalls'] = $toolCalls;

        return $self;
    }

    /**
     * The content of the message. Absent on an assistant message that only calls tools.
     */
    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Per-message details such as the speech-to-text model or latency measurements. Informational: its keys are not a stable contract.
     *
     * @param array<string,mixed> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * The role of the message sender. `tool` entries are the results of tools the assistant called.
     *
     * @param Role|value-of<Role> $role
     */
    public function withRole(Role|string $role): self
    {
        $self = clone $this;
        $self['role'] = $role;

        return $self;
    }

    /**
     * The `id` of the tool call this message answers. Only present on `tool` messages.
     */
    public function withToolCallID(string $toolCallID): self
    {
        $self = clone $this;
        $self['toolCallID'] = $toolCallID;

        return $self;
    }

    /**
     * Tools the assistant called. Only present on `assistant` messages that call tools.
     *
     * @param list<ToolCall|ToolCallShape> $toolCalls
     */
    public function withToolCalls(array $toolCalls): self
    {
        $self = clone $this;
        $self['toolCalls'] = $toolCalls;

        return $self;
    }
}
