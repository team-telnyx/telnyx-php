<?php

declare(strict_types=1);

namespace Telnyx\Iam\ServiceAccounts\FederatedCredentials;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential\RecordType;
use Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredential\Type;

/**
 * @phpstan-import-type ServiceAccountFederatedCredentialGitHubParamsShape from \Telnyx\Iam\ServiceAccounts\FederatedCredentials\ServiceAccountFederatedCredentialGitHubParams
 *
 * @phpstan-type ServiceAccountFederatedCredentialShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   params: ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape,
 *   recordType: RecordType|value-of<RecordType>,
 *   serviceAccountID: string,
 *   type: Type|value-of<Type>,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ServiceAccountFederatedCredential implements BaseModel
{
    /** @use SdkModel<ServiceAccountFederatedCredentialShape> */
    use SdkModel;

    /**
     * The federated credential's ID.
     */
    #[Required]
    public string $id;

    /**
     * When the federated credential was added.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The GitHub Actions workflow runs a federated credential of type `github` names.
     */
    #[Required]
    public ServiceAccountFederatedCredentialGitHubParams $params;

    /**
     * Identifies the type of the resource.
     *
     * @var value-of<RecordType> $recordType
     */
    #[Required('record_type', enum: RecordType::class)]
    public string $recordType;

    /**
     * The ID of the service account the workloads act as.
     */
    #[Required('service_account_id')]
    public string $serviceAccountID;

    /**
     * The platform that signs the workloads' tokens.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * When the federated credential last changed.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new ServiceAccountFederatedCredential()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServiceAccountFederatedCredential::with(
     *   id: ...,
     *   createdAt: ...,
     *   params: ...,
     *   recordType: ...,
     *   serviceAccountID: ...,
     *   type: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServiceAccountFederatedCredential)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withParams(...)
     *   ->withRecordType(...)
     *   ->withServiceAccountID(...)
     *   ->withType(...)
     *   ->withUpdatedAt(...)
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
     * @param ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape $params
     * @param RecordType|value-of<RecordType> $recordType
     * @param Type|value-of<Type> $type
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        ServiceAccountFederatedCredentialGitHubParams|array $params,
        RecordType|string $recordType,
        string $serviceAccountID,
        Type|string $type,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['params'] = $params;
        $self['recordType'] = $recordType;
        $self['serviceAccountID'] = $serviceAccountID;
        $self['type'] = $type;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The federated credential's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the federated credential was added.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The GitHub Actions workflow runs a federated credential of type `github` names.
     *
     * @param ServiceAccountFederatedCredentialGitHubParams|ServiceAccountFederatedCredentialGitHubParamsShape $params
     */
    public function withParams(
        ServiceAccountFederatedCredentialGitHubParams|array $params
    ): self {
        $self = clone $this;
        $self['params'] = $params;

        return $self;
    }

    /**
     * Identifies the type of the resource.
     *
     * @param RecordType|value-of<RecordType> $recordType
     */
    public function withRecordType(RecordType|string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * The ID of the service account the workloads act as.
     */
    public function withServiceAccountID(string $serviceAccountID): self
    {
        $self = clone $this;
        $self['serviceAccountID'] = $serviceAccountID;

        return $self;
    }

    /**
     * The platform that signs the workloads' tokens.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When the federated credential last changed.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
