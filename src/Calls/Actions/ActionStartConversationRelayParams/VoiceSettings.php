<?php

declare(strict_types=1);

namespace Telnyx\Calls\Actions\ActionStartConversationRelayParams;

use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\AwsVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\AzureVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\ElevenLabsVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\InworldVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\MinimaxVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\ResembleVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\SonioxVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\TelnyxVoiceSettings;
use Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\XAIVoiceSettings;
use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * The settings associated with the voice selected. `background_audio` sets audio that loops under the relay session for its whole duration.
 *
 * @phpstan-import-type ElevenLabsVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\ElevenLabsVoiceSettings
 * @phpstan-import-type TelnyxVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\TelnyxVoiceSettings
 * @phpstan-import-type AwsVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\AwsVoiceSettings
 * @phpstan-import-type MinimaxVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\MinimaxVoiceSettings
 * @phpstan-import-type AzureVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\AzureVoiceSettings
 * @phpstan-import-type ResembleVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\ResembleVoiceSettings
 * @phpstan-import-type InworldVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\InworldVoiceSettings
 * @phpstan-import-type XAIVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\XAIVoiceSettings
 * @phpstan-import-type SonioxVoiceSettingsShape from \Telnyx\Calls\Actions\ActionStartConversationRelayParams\VoiceSettings\SonioxVoiceSettings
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
