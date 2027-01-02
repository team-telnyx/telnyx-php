<?php

declare(strict_types=1);

namespace Telnyx\AgentRepos;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Returns the organization's events oldest first, paged with a cursor. limit is 1 to 200 and defaults to 50.
 *
 * @see Telnyx\Services\AgentReposService::retrieveEvents()
 *
 * @phpstan-type AgentRepoRetrieveEventsParamsShape = array{
 *   cursor?: string|null, limit?: int|null
 * }
 */
final class AgentRepoRetrieveEventsParams implements BaseModel
{
    /** @use SdkModel<AgentRepoRetrieveEventsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The next_cursor of the previous answer, to read the next page.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * How many events to return, from 1 to 200. Defaults to 50.
     */
    #[Optional]
    public ?int $limit;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $cursor = null, ?int $limit = null): self
    {
        $self = new self;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $limit && $self['limit'] = $limit;

        return $self;
    }

    /**
     * The next_cursor of the previous answer, to read the next page.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * How many events to return, from 1 to 200. Defaults to 50.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }
}
