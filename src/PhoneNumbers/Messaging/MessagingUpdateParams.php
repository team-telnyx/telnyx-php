<?php

declare(strict_types=1);

namespace Telnyx\PhoneNumbers\Messaging;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Updates the messaging product, messaging profile, or both for the specified phone number.
 *
 * @see Telnyx\Services\PhoneNumbers\MessagingService::update()
 *
 * @phpstan-type MessagingUpdateParamsShape = array{
 *   messagingProduct?: string|null,
 *   messagingProfileID?: string|null,
 *   tags?: list<string>|null,
 *   testMode?: bool|null,
 * }
 */
final class MessagingUpdateParams implements BaseModel
{
    /** @use SdkModel<MessagingUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Configure the messaging product for this number:
     *
     * * Omit this field or set its value to `null` to keep the current value.
     * * Set this field to a quoted product ID to set this phone number to that product
     */
    #[Optional('messaging_product')]
    public ?string $messagingProduct;

    /**
     * Configure the messaging profile this phone number is assigned to:
     *
     * * Omit this field or set its value to `null` to keep the current value.
     * * Set this field to `""` to unassign the number from its messaging profile
     * * Set this field to a quoted UUID of a messaging profile to assign this number to that messaging profile
     */
    #[Optional('messaging_profile_id')]
    public ?string $messagingProfileID;

    /**
     * Tags to set on this phone number.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * If true, one can send test messages from this number to the verified phone number.
     */
    #[Optional('test_mode')]
    public ?bool $testMode;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $tags
     */
    public static function with(
        ?string $messagingProduct = null,
        ?string $messagingProfileID = null,
        ?array $tags = null,
        ?bool $testMode = null,
    ): self {
        $self = new self;

        null !== $messagingProduct && $self['messagingProduct'] = $messagingProduct;
        null !== $messagingProfileID && $self['messagingProfileID'] = $messagingProfileID;
        null !== $tags && $self['tags'] = $tags;
        null !== $testMode && $self['testMode'] = $testMode;

        return $self;
    }

    /**
     * Configure the messaging product for this number:
     *
     * * Omit this field or set its value to `null` to keep the current value.
     * * Set this field to a quoted product ID to set this phone number to that product
     */
    public function withMessagingProduct(string $messagingProduct): self
    {
        $self = clone $this;
        $self['messagingProduct'] = $messagingProduct;

        return $self;
    }

    /**
     * Configure the messaging profile this phone number is assigned to:
     *
     * * Omit this field or set its value to `null` to keep the current value.
     * * Set this field to `""` to unassign the number from its messaging profile
     * * Set this field to a quoted UUID of a messaging profile to assign this number to that messaging profile
     */
    public function withMessagingProfileID(string $messagingProfileID): self
    {
        $self = clone $this;
        $self['messagingProfileID'] = $messagingProfileID;

        return $self;
    }

    /**
     * Tags to set on this phone number.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * If true, one can send test messages from this number to the verified phone number.
     */
    public function withTestMode(bool $testMode): self
    {
        $self = clone $this;
        $self['testMode'] = $testMode;

        return $self;
    }
}
