<?php

declare(strict_types=1);

namespace Telnyx\MeetingBotLoginGroups\Logins;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Add a bot account to a login group, or replace the secret of an address already in the group. Teams logins take `email` and `password`; Google Meet logins take `email`, `certificate`, and `private_key`. Secrets are stored encrypted and never returned. A group holds up to 100 logins.
 *
 * @see Telnyx\Services\MeetingBotLoginGroups\LoginsService::create()
 *
 * @phpstan-type LoginCreateParamsShape = array{
 *   email: string,
 *   password: string,
 *   certificate: string,
 *   privateKey: string,
 *   workspaceDomain?: string|null,
 * }
 */
final class LoginCreateParams implements BaseModel
{
    /** @use SdkModel<LoginCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Google Workspace user address.
     */
    #[Required]
    public string $email;

    /**
     * The account's password, on a single line. The account must not require multi-factor authentication.
     */
    #[Required]
    public string $password;

    /**
     * PEM X.509 certificate uploaded as the verification certificate of the Workspace single sign-on profile.
     */
    #[Required]
    public string $certificate;

    /**
     * PEM RSA private key matching `certificate`, used to sign the SAML response for this user.
     */
    #[Required('private_key')]
    public string $privateKey;

    /**
     * Workspace domain used as the SAML issuer. Defaults to the domain of `email`.
     */
    #[Optional('workspace_domain')]
    public ?string $workspaceDomain;

    /**
     * `new LoginCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginCreateParams::with(
     *   email: ..., password: ..., certificate: ..., privateKey: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginCreateParams)
     *   ->withEmail(...)
     *   ->withPassword(...)
     *   ->withCertificate(...)
     *   ->withPrivateKey(...)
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
        string $email,
        string $password,
        string $certificate,
        string $privateKey,
        ?string $workspaceDomain = null,
    ): self {
        $self = new self;

        $self['email'] = $email;
        $self['password'] = $password;
        $self['certificate'] = $certificate;
        $self['privateKey'] = $privateKey;

        null !== $workspaceDomain && $self['workspaceDomain'] = $workspaceDomain;

        return $self;
    }

    /**
     * Google Workspace user address.
     */
    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * The account's password, on a single line. The account must not require multi-factor authentication.
     */
    public function withPassword(string $password): self
    {
        $self = clone $this;
        $self['password'] = $password;

        return $self;
    }

    /**
     * PEM X.509 certificate uploaded as the verification certificate of the Workspace single sign-on profile.
     */
    public function withCertificate(string $certificate): self
    {
        $self = clone $this;
        $self['certificate'] = $certificate;

        return $self;
    }

    /**
     * PEM RSA private key matching `certificate`, used to sign the SAML response for this user.
     */
    public function withPrivateKey(string $privateKey): self
    {
        $self = clone $this;
        $self['privateKey'] = $privateKey;

        return $self;
    }

    /**
     * Workspace domain used as the SAML issuer. Defaults to the domain of `email`.
     */
    public function withWorkspaceDomain(string $workspaceDomain): self
    {
        $self = clone $this;
        $self['workspaceDomain'] = $workspaceDomain;

        return $self;
    }
}
