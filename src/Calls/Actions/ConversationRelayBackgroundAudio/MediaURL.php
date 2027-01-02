<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ConversationRelayBackgroundAudio;

use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL\Type;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type MediaURLShape = array{type: Type|value-of<Type>, value: string}
 */
final class MediaURL implements BaseModel
{
    /** @use SdkModel<MediaURLShape> */
    use SdkModel;

    /**
     * Provide a direct URL to an audio file. The audio loops during the relay session.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Absolute HTTP(S) URL of an MP3 or WAV file.
     */
    #[Required]
    public string $value;

    /**
     * `new MediaURL()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MediaURL::with(type: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MediaURL)->withType(...)->withValue(...)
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
     * Provide a direct URL to an audio file. The audio loops during the relay session.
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
     * Absolute HTTP(S) URL of an MP3 or WAV file.
     */
    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
