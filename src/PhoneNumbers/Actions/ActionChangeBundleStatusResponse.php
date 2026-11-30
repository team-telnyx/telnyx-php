<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\Actions;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type NumbersPhoneNumberWithVoiceSettingsShape from \Telnyx\PhoneNumbers\Actions\NumbersPhoneNumberWithVoiceSettings
 *
 * @phpstan-type ActionChangeBundleStatusResponseShape = array{
 *   data?: null|NumbersPhoneNumberWithVoiceSettings|NumbersPhoneNumberWithVoiceSettingsShape,
 * }
 */
final class ActionChangeBundleStatusResponse implements BaseModel
{
    /** @use SdkModel<ActionChangeBundleStatusResponseShape> */
    use SdkModel;

    #[Optional]
    public ?NumbersPhoneNumberWithVoiceSettings $data;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param NumbersPhoneNumberWithVoiceSettings|NumbersPhoneNumberWithVoiceSettingsShape|null $data
     */
    public static function with(
        NumbersPhoneNumberWithVoiceSettings|array|null $data = null
    ): self {
        $self = new self;

        null !== $data && $self['data'] = $data;

        return $self;
    }

    /**
     * @param NumbersPhoneNumberWithVoiceSettings|NumbersPhoneNumberWithVoiceSettingsShape $data
     */
    public function withData(
        NumbersPhoneNumberWithVoiceSettings|array $data
    ): self {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
