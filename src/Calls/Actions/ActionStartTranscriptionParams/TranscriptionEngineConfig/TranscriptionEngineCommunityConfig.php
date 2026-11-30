<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartTranscriptionParams\TranscriptionEngineConfig;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Settings for a community STT engine, used with the engine's name in `transcription_engine` (any name that is not a built-in engine). See [Community STT engines](/docs/voice/stt/community-engines).
 *
 * @phpstan-type TranscriptionEngineCommunityConfigShape = array{
 *   apiKeyRef: string,
 *   interimResults?: bool|null,
 *   language?: string|null,
 *   transcriptionModel?: string|null,
 * }
 */
final class TranscriptionEngineCommunityConfig implements BaseModel
{
    /** @use SdkModel<TranscriptionEngineCommunityConfigShape> */
    use SdkModel;

    /**
     * The identifier of the [integration secret](/api-reference/integration-secrets/create-a-secret) in your organization that holds the key the engine expects. The engine is called with your own key: Telnyx holds none for it.
     */
    #[Required('api_key_ref')]
    public string $apiKeyRef;

    /**
     * Whether to send interim (non-final) transcription results in addition to final ones.
     */
    #[Optional('interim_results')]
    public ?bool $interimResults;

    /**
     * The language of the audio to be transcribed. Unlike the built-in engines, this isn't checked against a fixed list: it is passed through to the registered engine, which accepts the languages its selected model lists. `auto` resolves to that model's language when it lists only one.
     */
    #[Optional]
    public ?string $language;

    /**
     * One of the community engine's own models, as listed in its `models`. Without it, the engine's default model is used.
     */
    #[Optional('transcription_model')]
    public ?string $transcriptionModel;

    /**
     * `new TranscriptionEngineCommunityConfig()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TranscriptionEngineCommunityConfig::with(apiKeyRef: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TranscriptionEngineCommunityConfig)->withAPIKeyRef(...)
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
     */
    public static function with(
        string $apiKeyRef,
        ?bool $interimResults = null,
        ?string $language = null,
        ?string $transcriptionModel = null,
    ): self {
        $self = new self;

        $self['apiKeyRef'] = $apiKeyRef;

        null !== $interimResults && $self['interimResults'] = $interimResults;
        null !== $language && $self['language'] = $language;
        null !== $transcriptionModel && $self['transcriptionModel'] = $transcriptionModel;

        return $self;
    }

    /**
     * The identifier of the [integration secret](/api-reference/integration-secrets/create-a-secret) in your organization that holds the key the engine expects. The engine is called with your own key: Telnyx holds none for it.
     */
    public function withAPIKeyRef(string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * Whether to send interim (non-final) transcription results in addition to final ones.
     */
    public function withInterimResults(bool $interimResults): self
    {
        $self = clone $this;
        $self['interimResults'] = $interimResults;

        return $self;
    }

    /**
     * The language of the audio to be transcribed. Unlike the built-in engines, this isn't checked against a fixed list: it is passed through to the registered engine, which accepts the languages its selected model lists. `auto` resolves to that model's language when it lists only one.
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * One of the community engine's own models, as listed in its `models`. Without it, the engine's default model is used.
     */
    public function withTranscriptionModel(string $transcriptionModel): self
    {
        $self = clone $this;
        $self['transcriptionModel'] = $transcriptionModel;

        return $self;
    }
}
