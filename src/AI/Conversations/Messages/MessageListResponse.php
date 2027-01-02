<?php

declare(strict_types=1);

namespace Telnyx\AI\Conversations\Messages;

use Telnyx\AI\Conversations\Messages\MessageListResponse\Metadata;
use Telnyx\AI\Conversations\Messages\MessageListResponse\Role;
use Telnyx\AI\Conversations\Messages\MessageListResponse\ToolCall;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * @phpstan-import-type MetadataVariants from \Telnyx\AI\Conversations\Messages\MessageListResponse\Metadata
 * @phpstan-import-type MetadataShape from \Telnyx\AI\Conversations\Messages\MessageListResponse\Metadata
 * @phpstan-import-type ToolCallShape from \Telnyx\AI\Conversations\Messages\MessageListResponse\ToolCall
 *
 * @phpstan-type MessageListResponseShape = array{
 *   role: Role|value-of<Role>,
 *   text: string,
 *   createdAt?: \DateTimeInterface|null,
 *   endedAt?: \DateTimeInterface|null,
 *   metadata?: array<string,MetadataShape>|null,
 *   sentAt?: \DateTimeInterface|null,
 *   toolCalls?: list<ToolCall|ToolCallShape>|null,
 * }
 */
final class MessageListResponse implements BaseModel
{
    /** @use SdkModel<MessageListResponseShape> */
    use SdkModel;

    /**
     * The role of the message sender.
     *
     * @var value-of<Role> $role
     */
    #[Required(enum: Role::class)]
    public string $role;

    /**
     * The message content. Can be null for tool calls.
     */
    #[Required]
    public string $text;

    /**
     * The datetime the message was created on the conversation. This does not necesarily correspond to the time the message was sent. The best field to use to determine the time the end user experienced the message is `sent_at`.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * When the message turn ended. On user messages, the time end-of-speech was detected; on assistant messages, the time the response finished. Optional on message create; null while the message has not ended.
     */
    #[Optional('ended_at', nullable: true)]
    public ?\DateTimeInterface $endedAt;

    /** @var array<string,MetadataVariants>|null $metadata */
    #[Optional(map: Metadata::class)]
    public ?array $metadata;

    /**
     * The datetime the message was sent to the end user.
     */
    #[Optional('sent_at')]
    public ?\DateTimeInterface $sentAt;

    /**
     * Optional tool calls made by the assistant.
     *
     * @var list<ToolCall>|null $toolCalls
     */
    #[Optional('tool_calls', list: ToolCall::class)]
    public ?array $toolCalls;

    /**
     * `new MessageListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MessageListResponse::with(role: ..., text: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MessageListResponse)->withRole(...)->withText(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Role|value-of<Role> $role
     * @param array<string,MetadataShape>|null $metadata
     * @param list<ToolCall|ToolCallShape>|null $toolCalls
     */
    public static function with(
        Role|string $role,
        string $text,
        \DateTimeInterface|Omitted|null $endedAt = Omitted::VALUE,
        ?\DateTimeInterface $createdAt = null,
        ?array $metadata = null,
        ?\DateTimeInterface $sentAt = null,
        ?array $toolCalls = null,
    ): self {
        $self = new self;

        $self['role'] = $role;
        $self['text'] = $text;

        null !== $createdAt && $self['createdAt'] = $createdAt;
        Omitted::VALUE !== $endedAt && $self['endedAt'] = $endedAt;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $sentAt && $self['sentAt'] = $sentAt;
        null !== $toolCalls && $self['toolCalls'] = $toolCalls;

        return $self;
    }

    /**
     * The role of the message sender.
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
     * The message content. Can be null for tool calls.
     */
    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * The datetime the message was created on the conversation. This does not necesarily correspond to the time the message was sent. The best field to use to determine the time the end user experienced the message is `sent_at`.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * When the message turn ended. On user messages, the time end-of-speech was detected; on assistant messages, the time the response finished. Optional on message create; null while the message has not ended.
     */
    public function withEndedAt(?\DateTimeInterface $endedAt): self
    {
        $self = clone $this;
        $self['endedAt'] = $endedAt;

        return $self;
    }

    /**
     * @param array<string,MetadataShape> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * The datetime the message was sent to the end user.
     */
    public function withSentAt(\DateTimeInterface $sentAt): self
    {
        $self = clone $this;
        $self['sentAt'] = $sentAt;

        return $self;
    }

    /**
     * Optional tool calls made by the assistant.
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
