<?php

declare(strict_types=1);

namespace Telnyx\Calls\ConversationRelayEmbeddedConfig;

use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\AwsVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\AzureVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\ElevenLabsVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\InworldVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\MinimaxVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\ResembleVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\SonioxVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\TelnyxVoiceSettings;
use Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\XAIVoiceSettings;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * The settings associated with the voice selected. `background_audio` sets audio that loops under the relay session for its whole duration.
 *
 * @phpstan-import-type ElevenLabsVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\ElevenLabsVoiceSettings
 * @phpstan-import-type TelnyxVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\TelnyxVoiceSettings
 * @phpstan-import-type AwsVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\AwsVoiceSettings
 * @phpstan-import-type MinimaxVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\MinimaxVoiceSettings
 * @phpstan-import-type AzureVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\AzureVoiceSettings
 * @phpstan-import-type ResembleVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\ResembleVoiceSettings
 * @phpstan-import-type InworldVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\InworldVoiceSettings
 * @phpstan-import-type XAIVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\XAIVoiceSettings
 * @phpstan-import-type SonioxVoiceSettingsShape from \Telnyx\Calls\ConversationRelayEmbeddedConfig\VoiceSettings\SonioxVoiceSettings
 *
 * @phpstan-type VoiceSettingsVariants = ElevenLabsVoiceSettings|TelnyxVoiceSettings|AwsVoiceSettings|MinimaxVoiceSettings|AzureVoiceSettings|ResembleVoiceSettings|InworldVoiceSettings|XAIVoiceSettings|SonioxVoiceSettings
 * @phpstan-type VoiceSettingsShape = VoiceSettingsVariants|ElevenLabsVoiceSettingsShape|TelnyxVoiceSettingsShape|AwsVoiceSettingsShape|MinimaxVoiceSettingsShape|AzureVoiceSettingsShape|ResembleVoiceSettingsShape|InworldVoiceSettingsShape|XAIVoiceSettingsShape|SonioxVoiceSettingsShape
 */
final class VoiceSettings implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            ElevenLabsVoiceSettings::class,
            TelnyxVoiceSettings::class,
            AwsVoiceSettings::class,
            MinimaxVoiceSettings::class,
            AzureVoiceSettings::class,
            ResembleVoiceSettings::class,
            InworldVoiceSettings::class,
            XAIVoiceSettings::class,
            SonioxVoiceSettings::class,
        ];
    }
}
