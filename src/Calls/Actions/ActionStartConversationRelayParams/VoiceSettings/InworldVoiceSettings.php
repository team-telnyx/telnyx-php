<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings;

use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\InworldVoiceSettings\DeliveryMode;
use Telnyx\InworldVoiceSettings\Type;

/**
 * @phpstan-import-type ConversationRelayBackgroundAudioVariants from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 * @phpstan-import-type ConversationRelayBackgroundAudioShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 *
 * @phpstan-type InworldVoiceSettingsShape = array{
 *   type: Type|value-of<Type>,
 *   deliveryMode?: null|DeliveryMode|value-of<DeliveryMode>,
 *   backgroundAudio?: ConversationRelayBackgroundAudioShape|null,
 * }
 */
final class InworldVoiceSettings implements BaseModel
{
    /** @use SdkModel<InworldVoiceSettingsShape> */
    use SdkModel;

    /**
     * Voice settings provider type.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Controls the expressiveness and consistency of the Inworld `TTS2` model's speech synthesis. `STABLE` favors consistent, predictable output, `CREATIVE` allows more expressive variation, and `BALANCED` sits in between. Optional and only supported by `TTS2`; when omitted, the provider default applies.
     *
     * @var value-of<DeliveryMode>|null $deliveryMode
     */
    #[Optional('delivery_mode', enum: DeliveryMode::class)]
    public ?string $deliveryMode;

    /**
     * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
     *
     * @var ConversationRelayBackgroundAudioVariants|null $backgroundAudio
     */
    #[Optional('background_audio')]
    public PredefinedMedia|MediaURL|MediaName|null $backgroundAudio;

    /**
     * `new InworldVoiceSettings()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * InworldVoiceSettings::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new InworldVoiceSettings)->withType(...)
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
     * @param DeliveryMode|value-of<DeliveryMode>|null $deliveryMode
     * @param ConversationRelayBackgroundAudioShape|null $backgroundAudio
     */
    public static function with(
        Type|string $type,
        DeliveryMode|string|null $deliveryMode = null,
        PredefinedMedia|array|MediaURL|MediaName|null $backgroundAudio = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        null !== $deliveryMode && $self['deliveryMode'] = $deliveryMode;
        null !== $backgroundAudio && $self['backgroundAudio'] = $backgroundAudio;

        return $self;
    }

    /**
     * Voice settings provider type.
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
     * Controls the expressiveness and consistency of the Inworld `TTS2` model's speech synthesis. `STABLE` favors consistent, predictable output, `CREATIVE` allows more expressive variation, and `BALANCED` sits in between. Optional and only supported by `TTS2`; when omitted, the provider default applies.
     *
     * @param DeliveryMode|value-of<DeliveryMode> $deliveryMode
     */
    public function withDeliveryMode(DeliveryMode|string $deliveryMode): self
    {
        $self = clone $this;
        $self['deliveryMode'] = $deliveryMode;

        return $self;
    }

    /**
     * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
     *
     * @param ConversationRelayBackgroundAudioShape $backgroundAudio
     */
    public function withBackgroundAudio(
        PredefinedMedia|array|MediaURL|MediaName $backgroundAudio
    ): self {
        $self = clone $this;
        $self['backgroundAudio'] = $backgroundAudio;

        return $self;
    }
}
