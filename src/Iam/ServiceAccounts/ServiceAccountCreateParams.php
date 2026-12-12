<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Creates a service account, a principal for a workload such as a server, a pipeline, or an integration. It starts `active` and authenticates with tokens of its own, created at `POST /v2/iam/service_accounts/{id}/tokens`. Give it roles with `POST /v2/iam/grants`.
 *
 * Its action is `service_accounts.create`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccountsService::create()
 *
 * @phpstan-type ServiceAccountCreateParamsShape = array{
 *   name: string, description?: string|null
 * }
 */
final class ServiceAccountCreateParams implements BaseModel
{
    /** @use SdkModel<ServiceAccountCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The service account's name, unique among the organization's service accounts.
     */
    #[Required]
    public string $name;

    /**
     * What the service account is for.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * `new ServiceAccountCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServiceAccountCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServiceAccountCreateParams)->withName(...)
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
        string $name,
        string|Omitted|null $description = Omitted::VALUE
    ): self {
        $self = new self;

        $self['name'] = $name;

        Omitted::VALUE !== $description && $self['description'] = $description;

        return $self;
    }

    /**
     * The service account's name, unique among the organization's service accounts.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * What the service account is for.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }
}
