<?php

declare(strict_types=1);

namespace Telnyx\Enterprises\Reputation\Loa\LoaListResponse;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   rndCallerAgentAppointment: bool, templateVersion: string
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * `true` when the form appoints Telnyx as the enterprise's Caller Agent for the FCC Reassigned Numbers Database (`reputation_loa_v2` and later). A signed LOA with this appointment is required before numbers hosted with another provider can be verified.
     */
    #[Required('rnd_caller_agent_appointment')]
    public bool $rndCallerAgentAppointment;

    /**
     * Name of the LOA form that `POST .../reputation/loa` renders today; the rendered PDF is named `<template_version>.pdf`. Send it as `loa_template_version` with a document generated from this form.
     */
    #[Required('template_version')]
    public string $templateVersion;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(rndCallerAgentAppointment: ..., templateVersion: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withRndCallerAgentAppointment(...)->withTemplateVersion(...)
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
        bool $rndCallerAgentAppointment,
        string $templateVersion
    ): self {
        $self = new self;

        $self['rndCallerAgentAppointment'] = $rndCallerAgentAppointment;
        $self['templateVersion'] = $templateVersion;

        return $self;
    }

    /**
     * `true` when the form appoints Telnyx as the enterprise's Caller Agent for the FCC Reassigned Numbers Database (`reputation_loa_v2` and later). A signed LOA with this appointment is required before numbers hosted with another provider can be verified.
     */
    public function withRndCallerAgentAppointment(
        bool $rndCallerAgentAppointment
    ): self {
        $self = clone $this;
        $self['rndCallerAgentAppointment'] = $rndCallerAgentAppointment;

        return $self;
    }

    /**
     * Name of the LOA form that `POST .../reputation/loa` renders today; the rendered PDF is named `<template_version>.pdf`. Send it as `loa_template_version` with a document generated from this form.
     */
    public function withTemplateVersion(string $templateVersion): self
    {
        $self = clone $this;
        $self['templateVersion'] = $templateVersion;

        return $self;
    }
}
