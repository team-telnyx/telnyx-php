<?php

declare(strict_types=1);

namespace Telnyx\Calls\ConversationRelayLanguage;

use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\AwsVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\AzureVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\ElevenLabsVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\InworldVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\MinimaxVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\ResembleVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\SonioxVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\TelnyxVoiceSettings;
use Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\XAIVoiceSettings;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * The settings associated with the voice selected. `background_audio` replaces the session's background audio while this language is active; a language without one uses the top-level `voice_settings.background_audio`.
 *
 * @phpstan-import-type ElevenLabsVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\ElevenLabsVoiceSettings
 * @phpstan-import-type TelnyxVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\TelnyxVoiceSettings
 * @phpstan-import-type AwsVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\AwsVoiceSettings
 * @phpstan-import-type MinimaxVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\MinimaxVoiceSettings
 * @phpstan-import-type AzureVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\AzureVoiceSettings
 * @phpstan-import-type ResembleVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\ResembleVoiceSettings
 * @phpstan-import-type InworldVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\InworldVoiceSettings
 * @phpstan-import-type XAIVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\XAIVoiceSettings
 * @phpstan-import-type SonioxVoiceSettingsShape from \Telnyx\Calls\ConversationRelayLanguage\VoiceSettings\SonioxVoiceSettings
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
