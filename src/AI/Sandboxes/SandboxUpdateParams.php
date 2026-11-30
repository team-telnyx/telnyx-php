<?php

declare(strict_types=1);

namespace Telnyx\AI\Sandboxes;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Replaces the sandbox's whole tag set; `{}` clears it. Tags are the only thing you can change after create; any other field is rejected. Works on terminated sandboxes too.
 *
 * @see Telnyx\Services\AI\SandboxesService::update()
 *
 * @phpstan-type SandboxUpdateParamsShape = array{
 *   tags: array<string,string>, idempotencyKey?: string|null
 * }
 */
final class SandboxUpdateParams implements BaseModel
{
    /** @use SdkModel<SandboxUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Replaces the whole tag set; `{}` clears it. Your own key/value labels, e.g. `{"project": "llm-ft"}`. At most 20 tags; keys 1–63 characters, values up to 255. Filter on them with `GET /ai/sandboxes?tag[<key>]=<value>`.
     *
     * @var array<string,string> $tags
     */
    #[Required(map: 'string')]
    public array $tags;

    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new SandboxUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SandboxUpdateParams::with(tags: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SandboxUpdateParams)->withTags(...)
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
     * @param array<string,string> $tags
     */
    public static function with(
        array $tags,
        ?string $idempotencyKey = null
    ): self {
        $self = new self;

        $self['tags'] = $tags;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    /**
     * Replaces the whole tag set; `{}` clears it. Your own key/value labels, e.g. `{"project": "llm-ft"}`. At most 20 tags; keys 1–63 characters, values up to 255. Filter on them with `GET /ai/sandboxes?tag[<key>]=<value>`.
     *
     * @param array<string,string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
