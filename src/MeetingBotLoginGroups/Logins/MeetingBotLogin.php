<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\Logins;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\MeetingBotLoginGroups\Logins\MeetingBotLogin\Status;

/**
 * One bot account in a login group. Passwords, certificates, and private keys are never returned.
 *
 * @phpstan-type MeetingBotLoginShape = array{
 *   id: string,
 *   consecutiveSignInFailures: int,
 *   createdAt: \DateTimeInterface,
 *   email: string,
 *   isActive: bool,
 *   lastSignInFailedAt: \DateTimeInterface|null,
 *   lastSignInSucceededAt: \DateTimeInterface|null,
 *   lastUsedAt: \DateTimeInterface|null,
 *   status: Status|value-of<Status>,
 *   updatedAt: \DateTimeInterface,
 *   workspaceDomain: string|null,
 * }
 */
final class MeetingBotLogin implements BaseModel
{
    /** @use SdkModel<MeetingBotLoginShape> */
    use SdkModel;

    /**
     * Login ID.
     */
    #[Required]
    public string $id;

    /**
     * Failed sign-ins since the last success or upload.
     */
    #[Required('consecutive_sign_in_failures')]
    public int $consecutiveSignInFailures;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The account's address, lowercased.
     */
    #[Required]
    public string $email;

    /**
     * Whether sessions can use the login.
     */
    #[Required('is_active')]
    public bool $isActive;

    /**
     * When a sign-in with the login last failed.
     */
    #[Required('last_sign_in_failed_at')]
    public ?\DateTimeInterface $lastSignInFailedAt;

    /**
     * When a sign-in with the login last succeeded.
     */
    #[Required('last_sign_in_succeeded_at')]
    public ?\DateTimeInterface $lastSignInSucceededAt;

    /**
     * When a session last used the login.
     */
    #[Required('last_used_at')]
    public ?\DateTimeInterface $lastUsedAt;

    /**
     * `unused`: no sign-in attempted yet. `ready`: the last sign-in succeeded, or only one has failed since. `failing`: two or more sign-ins failed in a row; fix the account and upload the login again to reset it.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Google Meet only: the Workspace domain whose single sign-on profile trusts the uploaded certificate. `null` for Teams.
     */
    #[Required('workspace_domain')]
    public ?string $workspaceDomain;

    /**
     * `new MeetingBotLogin()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeetingBotLogin::with(
     *   id: ...,
     *   consecutiveSignInFailures: ...,
     *   createdAt: ...,
     *   email: ...,
     *   isActive: ...,
     *   lastSignInFailedAt: ...,
     *   lastSignInSucceededAt: ...,
     *   lastUsedAt: ...,
     *   status: ...,
     *   updatedAt: ...,
     *   workspaceDomain: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeetingBotLogin)
     *   ->withID(...)
     *   ->withConsecutiveSignInFailures(...)
     *   ->withCreatedAt(...)
     *   ->withEmail(...)
     *   ->withIsActive(...)
     *   ->withLastSignInFailedAt(...)
     *   ->withLastSignInSucceededAt(...)
     *   ->withLastUsedAt(...)
     *   ->withStatus(...)
     *   ->withUpdatedAt(...)
     *   ->withWorkspaceDomain(...)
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
     * @param Status|value-of<Status> $status
     */
    public static function with(
        string $id,
        int $consecutiveSignInFailures,
        \DateTimeInterface $createdAt,
        string $email,
        bool $isActive,
        ?\DateTimeInterface $lastSignInFailedAt,
        ?\DateTimeInterface $lastSignInSucceededAt,
        ?\DateTimeInterface $lastUsedAt,
        Status|string $status,
        \DateTimeInterface $updatedAt,
        ?string $workspaceDomain,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['consecutiveSignInFailures'] = $consecutiveSignInFailures;
        $self['createdAt'] = $createdAt;
        $self['email'] = $email;
        $self['isActive'] = $isActive;
        $self['lastSignInFailedAt'] = $lastSignInFailedAt;
        $self['lastSignInSucceededAt'] = $lastSignInSucceededAt;
        $self['lastUsedAt'] = $lastUsedAt;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;
        $self['workspaceDomain'] = $workspaceDomain;

        return $self;
    }

    /**
     * Login ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Failed sign-ins since the last success or upload.
     */
    public function withConsecutiveSignInFailures(
        int $consecutiveSignInFailures
    ): self {
        $self = clone $this;
        $self['consecutiveSignInFailures'] = $consecutiveSignInFailures;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The account's address, lowercased.
     */
    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * Whether sessions can use the login.
     */
    public function withIsActive(bool $isActive): self
    {
        $self = clone $this;
        $self['isActive'] = $isActive;

        return $self;
    }

    /**
     * When a sign-in with the login last failed.
     */
    public function withLastSignInFailedAt(
        ?\DateTimeInterface $lastSignInFailedAt
    ): self {
        $self = clone $this;
        $self['lastSignInFailedAt'] = $lastSignInFailedAt;

        return $self;
    }

    /**
     * When a sign-in with the login last succeeded.
     */
    public function withLastSignInSucceededAt(
        ?\DateTimeInterface $lastSignInSucceededAt
    ): self {
        $self = clone $this;
        $self['lastSignInSucceededAt'] = $lastSignInSucceededAt;

        return $self;
    }

    /**
     * When a session last used the login.
     */
    public function withLastUsedAt(?\DateTimeInterface $lastUsedAt): self
    {
        $self = clone $this;
        $self['lastUsedAt'] = $lastUsedAt;

        return $self;
    }

    /**
     * `unused`: no sign-in attempted yet. `ready`: the last sign-in succeeded, or only one has failed since. `failing`: two or more sign-ins failed in a row; fix the account and upload the login again to reset it.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Google Meet only: the Workspace domain whose single sign-on profile trusts the uploaded certificate. `null` for Teams.
     */
    public function withWorkspaceDomain(?string $workspaceDomain): self
    {
        $self = clone $this;
        $self['workspaceDomain'] = $workspaceDomain;

        return $self;
    }
}
