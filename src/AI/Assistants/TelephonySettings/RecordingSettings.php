<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\TelephonySettings;

use Telnyx\AI\Assistants\TelephonySettings\RecordingSettings\Channels;
use Telnyx\AI\Assistants\TelephonySettings\RecordingSettings\Format;
use Telnyx\AI\Assistants\TelephonySettings\RecordingSettings\Redaction;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Configuration for call recording format and channel settings.
 *
 * @phpstan-type RecordingSettingsShape = array{
 *   channels?: null|Channels|value-of<Channels>,
 *   enabled?: bool|null,
 *   format?: null|Format|value-of<Format>,
 *   redaction?: list<Redaction|value-of<Redaction>>|null,
 *   stopOnConversationEnd?: bool|null,
 * }
 */
final class RecordingSettings implements BaseModel
{
    /** @use SdkModel<RecordingSettingsShape> */
    use SdkModel;

    /**
     * The number of channels for the recording. 'single' for mono, 'dual' for stereo.
     *
     * @var value-of<Channels>|null $channels
     */
    #[Optional(enum: Channels::class)]
    public ?string $channels;

    /**
     * Whether call recording is enabled. When set to false, calls will not be recorded regardless of other recording configuration.
     */
    #[Optional]
    public ?bool $enabled;

    /**
     * The format of the recording file.
     *
     * @var value-of<Format>|null $format
     */
    #[Optional(enum: Format::class)]
    public ?string $format;

    /**
     * Silences spoken details of the given kinds in the call recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). An empty list (the default) records without redaction. Redaction works on English speech only.
     *
     * @var list<value-of<Redaction>>|null $redaction
     */
    #[Optional(list: Redaction::class)]
    public ?array $redaction;

    /**
     * When enabled, the call recording will stop when the conversation ends (for example, when the assistant hangs up or the call is transferred). When disabled, recording continues until the call itself ends.
     */
    #[Optional('stop_on_conversation_end')]
    public ?bool $stopOnConversationEnd;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Channels|value-of<Channels>|null $channels
     * @param Format|value-of<Format>|null $format
     * @param list<Redaction|value-of<Redaction>>|null $redaction
     */
    public static function with(
        Channels|string|null $channels = null,
        ?bool $enabled = null,
        Format|string|null $format = null,
        ?array $redaction = null,
        ?bool $stopOnConversationEnd = null,
    ): self {
        $self = new self;

        null !== $channels && $self['channels'] = $channels;
        null !== $enabled && $self['enabled'] = $enabled;
        null !== $format && $self['format'] = $format;
        null !== $redaction && $self['redaction'] = $redaction;
        null !== $stopOnConversationEnd && $self['stopOnConversationEnd'] = $stopOnConversationEnd;

        return $self;
    }

    /**
     * The number of channels for the recording. 'single' for mono, 'dual' for stereo.
     *
     * @param Channels|value-of<Channels> $channels
     */
    public function withChannels(Channels|string $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * Whether call recording is enabled. When set to false, calls will not be recorded regardless of other recording configuration.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * The format of the recording file.
     *
     * @param Format|value-of<Format> $format
     */
    public function withFormat(Format|string $format): self
    {
        $self = clone $this;
        $self['format'] = $format;

        return $self;
    }

    /**
     * Silences spoken details of the given kinds in the call recording: `pci` (card number, expiry date, security code), `pii` (personal details such as names, phone numbers, addresses and other identifying numbers) and `phi` (health details such as medications, doses and conditions). An empty list (the default) records without redaction. Redaction works on English speech only.
     *
     * @param list<Redaction|value-of<Redaction>> $redaction
     */
    public function withRedaction(array $redaction): self
    {
        $self = clone $this;
        $self['redaction'] = $redaction;

        return $self;
    }

    /**
     * When enabled, the call recording will stop when the conversation ends (for example, when the assistant hangs up or the call is transferred). When disabled, recording continues until the call itself ends.
     */
    public function withStopOnConversationEnd(bool $stopOnConversationEnd): self
    {
        $self = clone $this;
        $self['stopOnConversationEnd'] = $stopOnConversationEnd;

        return $self;
    }
}
