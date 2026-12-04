<?php

declare(strict_types=1);

namespace Telnyx\AI\Conversations\Quality;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ConversationQualityShape from \Telnyx\AI\Conversations\Quality\ConversationQuality
 *
 * @phpstan-type QualityGetResponseShape = array{
 *   data: ConversationQuality|ConversationQualityShape
 * }
 */
final class QualityGetResponse implements BaseModel
{
    /** @use SdkModel<QualityGetResponseShape> */
    use SdkModel;

    /**
     * Per-call quality record of an AI Assistant voice call. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
     */
    #[Required]
    public ConversationQuality $data;

    /**
     * `new QualityGetResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * QualityGetResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new QualityGetResponse)->withData(...)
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
     * @param ConversationQuality|ConversationQualityShape $data
     */
    public static function with(ConversationQuality|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * Per-call quality record of an AI Assistant voice call. See [Call quality signals](https://developers.telnyx.com/docs/inference/ai-insights/call-quality) for definitions.
     *
     * @param ConversationQuality|ConversationQualityShape $data
     */
    public function withData(ConversationQuality|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
