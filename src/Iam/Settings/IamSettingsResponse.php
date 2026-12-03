<?php

declare(strict_types=1);

namespace Telnyx\Iam\Settings;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type IamSettingsShape from \Telnyx\Iam\Settings\IamSettings
 *
 * @phpstan-type IamSettingsResponseShape = array{
 *   data: IamSettings|IamSettingsShape
 * }
 */
final class IamSettingsResponse implements BaseModel
{
    /** @use SdkModel<IamSettingsResponseShape> */
    use SdkModel;

    #[Required]
    public IamSettings $data;

    /**
     * `new IamSettingsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IamSettingsResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IamSettingsResponse)->withData(...)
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
     * @param IamSettings|IamSettingsShape $data
     */
    public static function with(IamSettings|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param IamSettings|IamSettingsShape $data
     */
    public function withData(IamSettings|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
