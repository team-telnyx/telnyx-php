<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts\AI;

use Telnyx\AI\Conversations\Conversation;
use Telnyx\AI\Conversations\ConversationGetConversationsInsightsResponse;
use Telnyx\AI\Conversations\ConversationGetResponse;
use Telnyx\AI\Conversations\ConversationListResponse;
use Telnyx\AI\Conversations\ConversationUpdateResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\RequestOptions;

/**
 * @phpstan-import-type MetadataShape from \Telnyx\AI\Conversations\ConversationAddMessageParams\Metadata
 * @phpstan-import-type ToolChoiceShape from \Telnyx\AI\Conversations\ConversationAddMessageParams\ToolChoice
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface ConversationsContract
{
    /**
     * @api
     *
     * @param array<string,string> $metadata Body param: Metadata associated with the conversation. Set `ai_disabled` to `true` to create the conversation with AI message responses disabled.
     * @param string $name Body param
     * @param string $idempotencyKey Header param: Optional opaque, unquoted key for safely retrying the same logical request. Keys must contain 1 to 255 letters, numbers, hyphens, or underscores. Generate a unique UUID v4 for each operation and reuse it only when retrying that operation with the same request. Invalid headers—including duplicate, empty, malformed, or overlong values—return 400 with error code 10015. A request already in progress with the same key returns 409; reusing the key with a different request returns 422. Only successful responses are replayed, for up to 24 hours. Do not include sensitive data in the key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        ?array $metadata = null,
        ?string $name = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): Conversation;

    /**
     * @api
     *
     * @param string $conversationID The ID of the conversation to retrieve
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $conversationID,
        RequestOptions|array|null $requestOptions = null
    ): ConversationGetResponse;

    /**
     * @api
     *
     * @param string $conversationID The ID of the conversation to update
     * @param array<string,string> $metadata Metadata associated with the conversation. Set `ai_disabled` to `true` to stop AI from responding to messages (e.g., when a human agent takes over). Set to `false` to re-enable AI responses.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $conversationID,
        ?array $metadata = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConversationUpdateResponse;

    /**
     * @api
     *
     * @param string $id Filter by conversation ID (e.g. id=eq.123)
     * @param string $createdAt Filter by creation datetime (e.g., `created_at=gte.2025-01-01`)
     * @param string $lastMessageAt Filter by last message datetime (e.g., `last_message_at=lte.2025-06-01`)
     * @param int $limit Limit the number of returned conversations (e.g., `limit=10`)
     * @param string $metadataAssistantID Filter by assistant ID (e.g., `metadata->assistant_id=eq.assistant-123`)
     * @param string $metadataAssistantVersionID Filter by assistant version ID (e.g., `metadata->assistant_version_id=eq.20250812T114318034399`). The version that handled the conversation is stored in metadata when the conversation starts; conversations created before this field was tracked, or that never resolved a version, have no `assistant_version_id` and do not match this filter.
     * @param string $metadataCallControlID Filter by call control ID (e.g., `metadata->call_control_id=eq.v3:123`)
     * @param string $metadataTelnyxAgentTarget Filter by the phone number, SIP URI, or other identifier for the agent (e.g., `metadata->telnyx_agent_target=eq.+13128675309`)
     * @param string $metadataTelnyxConversationChannel Filter by conversation channel (e.g., `metadata->telnyx_conversation_channel=eq.phone_call`)
     * @param string $metadataTelnyxEndUserTarget Filter by the phone number, SIP URI, or other identifier for the end user (e.g., `metadata->telnyx_end_user_target=eq.+13128675309`)
     * @param string $name Filter by conversation Name (e.g. `name=like.Voice%`)
     * @param string $or Apply OR conditions using PostgREST syntax (e.g., `or=(created_at.gte.2025-04-01,last_message_at.gte.2025-04-01)`)
     * @param string $order Order the results by specific fields (e.g., `order=created_at.desc` or `order=last_message_at.asc`)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $id = null,
        ?string $createdAt = null,
        ?string $lastMessageAt = null,
        ?int $limit = null,
        ?string $metadataAssistantID = null,
        ?string $metadataAssistantVersionID = null,
        ?string $metadataCallControlID = null,
        ?string $metadataTelnyxAgentTarget = null,
        ?string $metadataTelnyxConversationChannel = null,
        ?string $metadataTelnyxEndUserTarget = null,
        ?string $name = null,
        ?string $or = null,
        ?string $order = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConversationListResponse;

    /**
     * @api
     *
     * @param string $conversationID The ID of the conversation to delete
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $conversationID,
        RequestOptions|array|null $requestOptions = null
    ): mixed;

    /**
     * @api
     *
     * @param string $conversationID Path param: The ID of the conversation
     * @param string $role Body param
     * @param string $content Body param
     * @param \DateTimeInterface|Omitted|null $endedAt Body param: When the message turn ended. On user messages, the time end-of-speech was detected; on assistant messages, the time the response finished. Optional on message create; null while the message has not ended.
     * @param array<string,MetadataShape> $metadata Body param
     * @param string $name Body param
     * @param \DateTimeInterface $sentAt Body param
     * @param string $toolCallID Body param
     * @param list<array<string,mixed>> $toolCalls Body param
     * @param ToolChoiceShape $toolChoice Body param
     * @param string $idempotencyKey Header param: Optional opaque, unquoted key for safely retrying the same logical request. Keys must contain 1 to 255 letters, numbers, hyphens, or underscores. Generate a unique UUID v4 for each operation and reuse it only when retrying that operation with the same request. Invalid headers—including duplicate, empty, malformed, or overlong values—return 400 with error code 10015. A request already in progress with the same key returns 409; reusing the key with a different request returns 422. Only successful responses are replayed, for up to 24 hours. Do not include sensitive data in the key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addMessage(
        string $conversationID,
        string $role,
        string $content = '',
        \DateTimeInterface|Omitted|null $endedAt = Omitted::VALUE,
        ?array $metadata = null,
        ?string $name = null,
        ?\DateTimeInterface $sentAt = null,
        ?string $toolCallID = null,
        ?array $toolCalls = null,
        string|array|null $toolChoice = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param string $insightID Unique identifier of the insight generation request to delete, as returned as `data.id` by the insight generation and insights-list operations. Note that the nested `conversation_insights[].insight_id` field returned in the insights-list response is the insight template ID, not the ID accepted here.
     * @param string $conversationID unique identifier of the conversation
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteDelete(
        string $insightID,
        string $conversationID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param string $conversationID unique identifier of the conversation
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveConversationsInsights(
        string $conversationID,
        RequestOptions|array|null $requestOptions = null
    ): ConversationGetConversationsInsightsResponse;
}
