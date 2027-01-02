<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Webhook\WebhookNewResponse;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   enabled?: bool|null,
 *   secretSet?: bool|null,
 *   updatedAt?: \DateTimeInterface|null,
 *   url?: string|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Whether delivery is enabled.
     */
    #[Optional]
    public ?bool $enabled;

    /**
     * Whether a signing secret is stored; always true in this answer.
     */
    #[Optional('secret_set')]
    public ?bool $secretSet;

    /**
     * When the record was written, as the request was handled.
     */
    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

    /**
     * Where events are delivered.
     */
    #[Optional]
    public ?string $url;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?bool $enabled = null,
        ?bool $secretSet = null,
        ?\DateTimeInterface $updatedAt = null,
        ?string $url = null,
    ): self {
        $self = new self;

        null !== $enabled && $self['enabled'] = $enabled;
        null !== $secretSet && $self['secretSet'] = $secretSet;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * Whether delivery is enabled.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * Whether a signing secret is stored; always true in this answer.
     */
    public function withSecretSet(bool $secretSet): self
    {
        $self = clone $this;
        $self['secretSet'] = $secretSet;

        return $self;
    }

    /**
     * When the record was written, as the request was handled.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Where events are delivered.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
