<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ConversationRelayBackgroundAudio;

use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName\Type;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type MediaNameShape = array{type: Type|value-of<Type>, value: string}
 */
final class MediaName implements BaseModel
{
    /** @use SdkModel<MediaNameShape> */
    use SdkModel;

    /**
     * Reference a previously uploaded media by its name from Telnyx Media Storage.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * The `media_name` of a media asset created with the [Media Storage API](/api-reference/media-storage-api/upload-media). The audio loops during the relay session.
     */
    #[Required]
    public string $value;

    /**
     * `new MediaName()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MediaName::with(type: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MediaName)->withType(...)->withValue(...)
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
     * @param Type|value-of<Type> $type
     */
    public static function with(Type|string $type, string $value): self
    {
        $self = new self;

        $self['type'] = $type;
        $self['value'] = $value;

        return $self;
    }

    /**
     * Reference a previously uploaded media by its name from Telnyx Media Storage.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The `media_name` of a media asset created with the [Media Storage API](/api-reference/media-storage-api/upload-media). The audio loops during the relay session.
     */
    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
