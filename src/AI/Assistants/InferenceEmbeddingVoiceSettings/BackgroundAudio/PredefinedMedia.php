<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio;

use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\PredefinedMedia\Type;
use Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\BackgroundAudio\PredefinedMedia\Value;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type PredefinedMediaShape = array{
 *   type: Type|value-of<Type>, value: Value|value-of<Value>, volume?: float|null
 * }
 */
final class PredefinedMedia implements BaseModel
{
    /** @use SdkModel<PredefinedMediaShape> */
    use SdkModel;

    /**
     * Select from predefined media options.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * The predefined media to use. `silence` disables background audio.
     *
     * @var value-of<Value> $value
     */
    #[Required(enum: Value::class)]
    public string $value;

    /**
     * Volume level for the predefined background audio. Supports values from 0.1 to 1.0 in 0.1 increments.
     */
    #[Optional]
    public ?float $volume;

    /**
     * `new PredefinedMedia()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PredefinedMedia::with(type: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PredefinedMedia)->withType(...)->withValue(...)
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
     * @param Value|value-of<Value> $value
     */
    public static function with(
        Type|string $type,
        Value|string $value = 'silence',
        ?float $volume = null
    ): self {
        $self = new self;

        $self['type'] = $type;
        $self['value'] = $value;

        null !== $volume && $self['volume'] = $volume;

        return $self;
    }

    /**
     * Select from predefined media options.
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
     * The predefined media to use. `silence` disables background audio.
     *
     * @param Value|value-of<Value> $value
     */
    public function withValue(Value|string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }

    /**
     * Volume level for the predefined background audio. Supports values from 0.1 to 1.0 in 0.1 increments.
     */
    public function withVolume(float $volume): self
    {
        $self = clone $this;
        $self['volume'] = $volume;

        return $self;
    }
}
