<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Webhook;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Stores where the organization wants its events sent. The url must be an absolute https URL and the secret 16 to 256 characters. The secret is required on every put.
 *
 * @see Telnyx\Services\AgentRepos\WebhookService::create()
 *
 * @phpstan-type WebhookCreateParamsShape = array{
 *   secret: string, url: string, enabled?: bool|null
 * }
 */
final class WebhookCreateParams implements BaseModel
{
    /** @use SdkModel<WebhookCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The signing secret, 16 to 256 characters.
     */
    #[Required]
    public string $secret;

    /**
     * Where events are delivered; an absolute https URL.
     */
    #[Required]
    public string $url;

    /**
     * Whether delivery is enabled. Defaults to false.
     */
    #[Optional]
    public ?bool $enabled;

    /**
     * `new WebhookCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebhookCreateParams::with(secret: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebhookCreateParams)->withSecret(...)->withURL(...)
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
     */
    public static function with(
        string $secret,
        string $url,
        ?bool $enabled = null
    ): self {
        $self = new self;

        $self['secret'] = $secret;
        $self['url'] = $url;

        null !== $enabled && $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * The signing secret, 16 to 256 characters.
     */
    public function withSecret(string $secret): self
    {
        $self = clone $this;
        $self['secret'] = $secret;

        return $self;
    }

    /**
     * Where events are delivered; an absolute https URL.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Whether delivery is enabled. Defaults to false.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }
}
