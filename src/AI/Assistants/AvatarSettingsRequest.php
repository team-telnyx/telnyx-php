<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants;

use Telnyx\AI\Assistants\AvatarSettingsRequest\BackgroundID;
use Telnyx\AI\Assistants\AvatarSettingsRequest\Model;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Configuration for the Telnyx open-source avatar provider. Use a stock avatar or an organization-owned custom avatar returned by the Avatars API. Discover the available stock catalog with GET /v2/ai/avatars and filter[avatar_type]=stock; follow meta.total_pages to load every page. Set exactly one non-null background selector: `background_id` for a preset, or `background_color` for a solid color. Omit the unused selector or set it to null. Both set, neither set, or an invalid color returns HTTP 400. Saved configurations return only the selected background field. The selected background is composited behind the avatar across the full video frame before video encoding; it applies when a new avatar session starts. Updating the saved configuration does not change an active session.
 *
 * @phpstan-type AvatarSettingsRequestShape = array{
 *   avatarID: string,
 *   model: Model|value-of<Model>,
 *   provider: 'telnyx',
 *   backgroundColor?: string|null,
 *   backgroundID?: null|BackgroundID|value-of<BackgroundID>,
 * }
 */
final class AvatarSettingsRequest implements BaseModel
{
    /** @use SdkModel<AvatarSettingsRequestShape> */
    use SdkModel;

    /**
     * Selects the Telnyx open-source avatar provider.
     *
     * @var 'telnyx' $provider
     */
    #[Required]
    public string $provider = 'telnyx';

    /**
     * The Telnyx stock avatar or organization-owned custom avatar to render.
     */
    #[Required('avatar_id')]
    public string $avatarID;

    /**
     * Required avatar model identifier, separate from `avatar_id`. The supported value is `foxtrot-1`. Omission, null, and unsupported model identifiers are rejected.
     *
     * @var value-of<Model> $model
     */
    #[Required(enum: Model::class)]
    public string $model;

    /**
     * Solid background color to render behind the avatar, as an opaque sRGB value in `#RRGGBB` format such as `#1F1F1F`. Set either `background_color` or `background_id`, never both: use this field for a solid color, or `background_id` for a preset scene. Required when `background_id` is omitted or null. Omit this field or set it to null when `background_id` is set. Accepts uppercase or lowercase hexadecimal digits and returns the saved value in uppercase. Shorthand hex, alpha channels, color names, CSS functions, whitespace, and empty strings are not accepted.
     */
    #[Optional('background_color', nullable: true)]
    public ?string $backgroundColor;

    /**
     * Preset background scene to render behind the avatar. Set either `background_id` or `background_color`, never both: use this field for a preset scene, or `background_color` for a solid color. Required when `background_color` is omitted or null. Omit this field or set it to null when `background_color` is set.
     *
     * @var value-of<BackgroundID>|null $backgroundID
     */
    #[Optional('background_id', enum: BackgroundID::class, nullable: true)]
    public ?string $backgroundID;

    /**
     * `new AvatarSettingsRequest()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AvatarSettingsRequest::with(avatarID: ..., model: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AvatarSettingsRequest)->withAvatarID(...)->withModel(...)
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
     * @param Model|value-of<Model> $model
     * @param Omitted|BackgroundID|value-of<BackgroundID>|null $backgroundID
     */
    public static function with(
        string $avatarID,
        Model|string $model,
        string|Omitted|null $backgroundColor = Omitted::VALUE,
        Omitted|BackgroundID|string|null $backgroundID = Omitted::VALUE,
    ): self {
        $self = new self;

        $self['avatarID'] = $avatarID;
        $self['model'] = $model;

        Omitted::VALUE !== $backgroundColor && $self['backgroundColor'] = $backgroundColor;
        Omitted::VALUE !== $backgroundID && $self['backgroundID'] = $backgroundID;

        return $self;
    }

    /**
     * The Telnyx stock avatar or organization-owned custom avatar to render.
     */
    public function withAvatarID(string $avatarID): self
    {
        $self = clone $this;
        $self['avatarID'] = $avatarID;

        return $self;
    }

    /**
     * Required avatar model identifier, separate from `avatar_id`. The supported value is `foxtrot-1`. Omission, null, and unsupported model identifiers are rejected.
     *
     * @param Model|value-of<Model> $model
     */
    public function withModel(Model|string $model): self
    {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * Selects the Telnyx open-source avatar provider.
     *
     * @param 'telnyx' $provider
     */
    public function withProvider(string $provider): self
    {
        $self = clone $this;
        $self['provider'] = $provider;

        return $self;
    }

    /**
     * Solid background color to render behind the avatar, as an opaque sRGB value in `#RRGGBB` format such as `#1F1F1F`. Set either `background_color` or `background_id`, never both: use this field for a solid color, or `background_id` for a preset scene. Required when `background_id` is omitted or null. Omit this field or set it to null when `background_id` is set. Accepts uppercase or lowercase hexadecimal digits and returns the saved value in uppercase. Shorthand hex, alpha channels, color names, CSS functions, whitespace, and empty strings are not accepted.
     */
    public function withBackgroundColor(?string $backgroundColor): self
    {
        $self = clone $this;
        $self['backgroundColor'] = $backgroundColor;

        return $self;
    }

    /**
     * Preset background scene to render behind the avatar. Set either `background_id` or `background_color`, never both: use this field for a preset scene, or `background_color` for a solid color. Required when `background_color` is omitted or null. Omit this field or set it to null when `background_color` is set.
     *
     * @param BackgroundID|value-of<BackgroundID>|null $backgroundID
     */
    public function withBackgroundID(
        BackgroundID|string|null $backgroundID
    ): self {
        $self = clone $this;
        $self['backgroundID'] = $backgroundID;

        return $self;
    }
}
