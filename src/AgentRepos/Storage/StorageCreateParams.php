<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos\Storage;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Names a bucket in the organization's own Telnyx Cloud Storage account to hold repository data (manifests and pack files); the small records stay in the home bucket. The bucket must already exist in the account's bucket list: Agent Repos never creates a named bucket, and proves it again every 10 minutes. No access key is sent or stored; Agent Repos acts with the identity of the request's API key. Before the bucket is accepted it is probed: it must accept a write, a read, a conditional write and a list, and refuse a stale conditional write. Storage may be set only while the organization has no namespace, because data is never moved between buckets. A body with a region and no bucket keeps the home bucket.
 *
 * @see Telnyx\Services\AgentRepos\StorageService::create()
 *
 * @phpstan-type StorageCreateParamsShape = array{
 *   region: string, bucket?: string|null
 * }
 */
final class StorageCreateParams implements BaseModel
{
    /** @use SdkModel<StorageCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The Telnyx Cloud Storage region of the bucket: `us-central-1`, `us-east-1` or `us-west-1`.
     */
    #[Required]
    public string $region;

    /**
     * The name of an existing bucket in the organization's account: 3 to 63 characters of lowercase letters, digits, dots and dashes, starting and ending with a letter or digit, and not shaped like an IP address. Omit it to keep the home bucket.
     */
    #[Optional]
    public ?string $bucket;

    /**
     * `new StorageCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StorageCreateParams::with(region: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StorageCreateParams)->withRegion(...)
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
    public static function with(string $region, ?string $bucket = null): self
    {
        $self = new self;

        $self['region'] = $region;

        null !== $bucket && $self['bucket'] = $bucket;

        return $self;
    }

    /**
     * The Telnyx Cloud Storage region of the bucket: `us-central-1`, `us-east-1` or `us-west-1`.
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * The name of an existing bucket in the organization's account: 3 to 63 characters of lowercase letters, digits, dots and dashes, starting and ending with a letter or digit, and not shaped like an IP address. Omit it to keep the home bucket.
     */
    public function withBucket(string $bucket): self
    {
        $self = clone $this;
        $self['bucket'] = $bucket;

        return $self;
    }
}
