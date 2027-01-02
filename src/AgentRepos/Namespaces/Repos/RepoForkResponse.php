<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Namespaces\Repos;

use Telnyx\AI\Assistants\Tests\TestSuites\Runs\Meta;
use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type MetaShape from \Telnyx\AI\Assistants\Tests\TestSuites\Runs\Meta
 *
 * @phpstan-type RepoForkResponseShape = array{
 *   data: mixed, meta?: null|Meta|MetaShape
 * }
 */
final class RepoForkResponse implements BaseModel
{
    /** @use SdkModel<RepoForkResponseShape> */
    use SdkModel;

    #[Required]
    public mixed $data;

    #[Optional]
    public ?Meta $meta;

    /**
     * `new RepoForkResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepoForkResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepoForkResponse)->withData(...)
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
     * @param Meta|MetaShape|null $meta
     */
    public static function with(mixed $data, Meta|array|null $meta = null): self
    {
        $self = new self;

        $self['data'] = $data;

        null !== $meta && $self['meta'] = $meta;

        return $self;
    }

    public function withData(mixed $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param Meta|MetaShape $meta
     */
    public function withMeta(Meta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
