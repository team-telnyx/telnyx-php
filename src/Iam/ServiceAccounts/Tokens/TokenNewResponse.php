<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\Tokens;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse\Data;

/**
 * @phpstan-import-type DataShape from \Telnyx\Iam\ServiceAccounts\Tokens\TokenNewResponse\Data
 *
 * @phpstan-type TokenNewResponseShape = array{data: Data|DataShape}
 */
final class TokenNewResponse implements BaseModel
{
    /** @use SdkModel<TokenNewResponseShape> */
    use SdkModel;

    #[Required]
    public Data $data;

    /**
     * `new TokenNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TokenNewResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TokenNewResponse)->withData(...)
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
     * @param Data|DataShape $data
     */
    public static function with(Data|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
