<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings;

use Telnyx\AzureVoiceSettings\Effect;
use Telnyx\AzureVoiceSettings\Gender;
use Telnyx\AzureVoiceSettings\Type;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaName;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\MediaURL;
use Telnyx\Calls\Actions\ConversationRelayBackgroundAudio\PredefinedMedia;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ConversationRelayBackgroundAudioVariants from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 * @phpstan-import-type ConversationRelayBackgroundAudioShape from \Telnyx\Calls\Actions\ConversationRelayBackgroundAudio
 *
 * @phpstan-type AzureVoiceSettingsShape = array{
 *   type: Type|value-of<Type>,
 *   apiKeyRef?: string|null,
 *   deploymentID?: string|null,
 *   effect?: null|Effect|value-of<Effect>,
 *   gender?: null|Gender|value-of<Gender>,
 *   region?: string|null,
 *   backgroundAudio?: ConversationRelayBackgroundAudioShape|null,
 * }
 */
final class AzureVoiceSettings implements BaseModel
{
    /** @use SdkModel<AzureVoiceSettingsShape> */
    use SdkModel;

    /**
     * Voice settings provider type.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * The `identifier` for an integration secret that refers to your Azure Speech API key.
     */
    #[Optional('api_key_ref')]
    public ?string $apiKeyRef;

    /**
     * The deployment ID for a custom Azure neural voice.
     */
    #[Optional('deployment_id')]
    public ?string $deploymentID;

    /**
     * Audio effect to apply.
     *
     * @var value-of<Effect>|null $effect
     */
    #[Optional(enum: Effect::class)]
    public ?string $effect;

    /**
     * Voice gender filter.
     *
     * @var value-of<Gender>|null $gender
     */
    #[Optional(enum: Gender::class)]
    public ?string $gender;

    /**
     * The Azure region for the Speech service (e.g., `eastus`, `westeurope`). Required when using a custom API key.
     */
    #[Optional]
    public ?string $region;

    /**
     * Background audio that Conversation Relay loops under the relay session. It starts with the session and stops when the session ends, so no `playback_stop` command is needed. `volume` applies to `predefined_media` only. An unrecognized `type` or `predefined_media` name, or a `media_url` value that isn't an absolute URL, plays silence without returning an error. This is the same setting as the TeXML `<ConversationRelay>` `backgroundAudioType` and `backgroundAudioValue` attributes; see [Background audio](/docs/voice/programmable-voice/texml-verbs/conversationrelay#background-audio).
     *
     * @var ConversationRelayBackgroundAudioVariants|null $backgroundAudio
     */
    #[Optional('background_audio')]
    public PredefinedMedia|MediaURL|MediaName|null $backgroundAudio;

    /**
     * `new AzureVoiceSettings()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AzureVoiceSettings::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AzureVoiceSettings)->withType(...)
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
     * @param Effect|value-of<Effect>|null $effect
     * @param Gender|value-of<Gender>|null $gender
     * @param ConversationRelayBackgroundAudioShape|null $backgroundAudio
     */
    public static function with(
        Type|string $type,
        ?string $apiKeyRef = null,
        ?string $deploymentID = null,
        Effect|string|null $effect = null,
        Gender|string|null $gender = null,
        ?string $region = null,
        PredefinedMedia|array|MediaURL|MediaName|null $backgroundAudio = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        null !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;
        null !== $deploymentID && $self['deploymentID'] = $deploymentID;
        null !== $effect && $self['effect'] = $effect;
        null !== $gender && $self['gender'] = $gender;
        null !== $region && $self['region'] = $region;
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
     * The `identifier` for an integration secret that refers to your Azure Speech API key.
     */
    public function withAPIKeyRef(string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * The deployment ID for a custom Azure neural voice.
     */
    public function withDeploymentID(string $deploymentID): self
    {
        $self = clone $this;
        $self['deploymentID'] = $deploymentID;

        return $self;
    }

    /**
     * Audio effect to apply.
     *
     * @param Effect|value-of<Effect> $effect
     */
    public function withEffect(Effect|string $effect): self
    {
        $self = clone $this;
        $self['effect'] = $effect;

        return $self;
    }

    /**
     * Voice gender filter.
     *
     * @param Gender|value-of<Gender> $gender
     */
    public function withGender(Gender|string $gender): self
    {
        $self = clone $this;
        $self['gender'] = $gender;

        return $self;
    }

    /**
     * The Azure region for the Speech service (e.g., `eastus`, `westeurope`). Required when using a custom API key.
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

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
