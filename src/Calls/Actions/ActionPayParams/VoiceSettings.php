<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionPayParams;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Provider credentials for the prompt `voice`. Pay uses only `api_key_ref` and ignores every other key. Required for ElevenLabs voices.
 *
 * @phpstan-type VoiceSettingsShape = array{apiKeyRef?: string|null}
 */
final class VoiceSettings implements BaseModel
{
    /** @use SdkModel<VoiceSettingsShape> */
    use SdkModel;

    /**
     * The `identifier` of an [integration secret](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) that holds the ElevenLabs API key. The key must belong to a workspace on the global ElevenLabs API; keys from ElevenLabs data-residency workspaces are not supported for Pay prompts.
     */
    #[Optional('api_key_ref')]
    public ?string $apiKeyRef;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $apiKeyRef = null): self
    {
        $self = new self;

        null !== $apiKeyRef && $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }

    /**
     * The `identifier` of an [integration secret](https://developers.telnyx.com/api-reference/integration-secrets/create-a-secret) that holds the ElevenLabs API key. The key must belong to a workspace on the global ElevenLabs API; keys from ElevenLabs data-residency workspaces are not supported for Pay prompts.
     */
    public function withAPIKeyRef(string $apiKeyRef): self
    {
        $self = clone $this;
        $self['apiKeyRef'] = $apiKeyRef;

        return $self;
    }
}
