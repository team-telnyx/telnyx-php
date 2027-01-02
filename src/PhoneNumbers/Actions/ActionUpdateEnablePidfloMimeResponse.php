<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\Actions;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type PhoneNumberWithEmbeddedVoiceSettingsShape from \Telnyx\PhoneNumbers\Actions\PhoneNumberWithEmbeddedVoiceSettings
 *
 * @phpstan-type ActionUpdateEnablePidfloMimeResponseShape = array{
 *   data: PhoneNumberWithEmbeddedVoiceSettings|PhoneNumberWithEmbeddedVoiceSettingsShape,
 * }
 */
final class ActionUpdateEnablePidfloMimeResponse implements BaseModel
{
    /** @use SdkModel<ActionUpdateEnablePidfloMimeResponseShape> */
    use SdkModel;

    #[Required]
    public PhoneNumberWithEmbeddedVoiceSettings $data;

    /**
     * `new ActionUpdateEnablePidfloMimeResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActionUpdateEnablePidfloMimeResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActionUpdateEnablePidfloMimeResponse)->withData(...)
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
     * @param PhoneNumberWithEmbeddedVoiceSettings|PhoneNumberWithEmbeddedVoiceSettingsShape $data
     */
    public static function with(
        PhoneNumberWithEmbeddedVoiceSettings|array $data
    ): self {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param PhoneNumberWithEmbeddedVoiceSettings|PhoneNumberWithEmbeddedVoiceSettingsShape $data
     */
    public function withData(
        PhoneNumberWithEmbeddedVoiceSettings|array $data
    ): self {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
