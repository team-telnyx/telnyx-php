<?php

declare(strict_types=1);

namespace Telnyx\AI\Conversations;

use Telnyx\AI\Assistants\Deleted\InferenceEmbeddingMeta;
use Telnyx\AI\Conversations\ConversationGetConversationsInsightsResponse\Data;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DataShape from \Telnyx\AI\Conversations\ConversationGetConversationsInsightsResponse\Data
 * @phpstan-import-type InferenceEmbeddingMetaShape from \Telnyx\AI\Assistants\Deleted\InferenceEmbeddingMeta
 *
 * @phpstan-type ConversationGetConversationsInsightsResponseShape = array{
 *   data: list<Data|DataShape>,
 *   meta: InferenceEmbeddingMeta|InferenceEmbeddingMetaShape,
 * }
 */
final class ConversationGetConversationsInsightsResponse implements BaseModel
{
    /** @use SdkModel<ConversationGetConversationsInsightsResponseShape> */
    use SdkModel;

    /** @var list<Data> $data */
    #[Required(list: Data::class)]
    public array $data;

    #[Required]
    public InferenceEmbeddingMeta $meta;

    /**
     * `new ConversationGetConversationsInsightsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConversationGetConversationsInsightsResponse::with(data: ..., meta: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConversationGetConversationsInsightsResponse)->withData(...)->withMeta(...)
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
     * @param list<Data|DataShape> $data
     * @param InferenceEmbeddingMeta|InferenceEmbeddingMetaShape $meta
     */
    public static function with(
        array $data,
        InferenceEmbeddingMeta|array $meta
    ): self {
        $self = new self;

        $self['data'] = $data;
        $self['meta'] = $meta;

        return $self;
    }

    /**
     * @param list<Data|DataShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param InferenceEmbeddingMeta|InferenceEmbeddingMetaShape $meta
     */
    public function withMeta(InferenceEmbeddingMeta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
