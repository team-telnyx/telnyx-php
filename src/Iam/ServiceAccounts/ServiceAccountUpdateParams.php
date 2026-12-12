<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;

/**
 * Changes a service account's name, its description, or both. A field left out keeps its value.
 *
 * Its action is `service_accounts.update`. The organization owner can always call this endpoint. Once the organization has enabled IAM, so can a user whose roles allow the action. Service account tokens get `403`.
 *
 * @see Telnyx\Services\Iam\ServiceAccountsService::update()
 *
 * @phpstan-type ServiceAccountUpdateParamsShape = array{
 *   description?: string|null, name?: string|null
 * }
 */
final class ServiceAccountUpdateParams implements BaseModel
{
    /** @use SdkModel<ServiceAccountUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * What the service account is for.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * The service account's name, unique among the organization's service accounts.
     */
    #[Optional]
    public ?string $name;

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
        string|Omitted|null $description = Omitted::VALUE,
        ?string $name = null
    ): self {
        $self = new self;

        Omitted::VALUE !== $description && $self['description'] = $description;
        null !== $name && $self['name'] = $name;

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

    /**
     * The service account's name, unique among the organization's service accounts.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
