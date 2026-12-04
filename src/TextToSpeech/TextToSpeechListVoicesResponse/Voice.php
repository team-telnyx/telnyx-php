<?php

declare(strict_types=1);

namespace Telnyx\TextToSpeech\TextToSpeechListVoicesResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * A voice available for text-to-speech synthesis.
 *
 * @phpstan-type VoiceShape = array{
 *   id?: string|null,
 *   accent?: string|null,
 *   gender?: string|null,
 *   hosted?: bool|null,
 *   language?: string|null,
 *   name?: string|null,
 *   provider?: string|null,
 * }
 */
final class Voice implements BaseModel
{
    /** @use SdkModel<VoiceShape> */
    use SdkModel;

    /**
     * Voice identifier.
     */
    #[Optional]
    public ?string $id;

    /**
     * Accent label, e.g. `New Zealand`, `American`, `British`. Omitted when unknown.
     */
    #[Optional]
    public ?string $accent;

    /**
     * Voice gender.
     */
    #[Optional]
    public ?string $gender;

    /**
     * Whether this voice runs on Telnyx-hosted infrastructure (`true`) or is provided by a third-party vendor (`false`).
     */
    #[Optional]
    public ?bool $hosted;

    /**
     * Language or locale code, e.g. `en`, `en-US`, `en-NZ`, `hi-IN`.
     */
    #[Optional]
    public ?string $language;

    /**
     * Voice name.
     */
    #[Optional]
    public ?string $name;

    /**
     * The TTS provider.
     */
    #[Optional]
    public ?string $provider;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?string $id = null,
        ?string $accent = null,
        ?string $gender = null,
        ?bool $hosted = null,
        ?string $language = null,
        ?string $name = null,
        ?string $provider = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $accent && $self['accent'] = $accent;
        null !== $gender && $self['gender'] = $gender;
        null !== $hosted && $self['hosted'] = $hosted;
        null !== $language && $self['language'] = $language;
        null !== $name && $self['name'] = $name;
        null !== $provider && $self['provider'] = $provider;

        return $self;
    }

    /**
     * Voice identifier.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Accent label, e.g. `New Zealand`, `American`, `British`. Omitted when unknown.
     */
    public function withAccent(string $accent): self
    {
        $self = clone $this;
        $self['accent'] = $accent;

        return $self;
    }

    /**
     * Voice gender.
     */
    public function withGender(string $gender): self
    {
        $self = clone $this;
        $self['gender'] = $gender;

        return $self;
    }

    /**
     * Whether this voice runs on Telnyx-hosted infrastructure (`true`) or is provided by a third-party vendor (`false`).
     */
    public function withHosted(bool $hosted): self
    {
        $self = clone $this;
        $self['hosted'] = $hosted;

        return $self;
    }

    /**
     * Language or locale code, e.g. `en`, `en-US`, `en-NZ`, `hi-IN`.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Voice name.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The TTS provider.
     */
    public function withProvider(string $provider): self
    {
        $self = clone $this;
        $self['provider'] = $provider;

        return $self;
    }
}
