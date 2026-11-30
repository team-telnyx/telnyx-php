<?php

declare(strict_types=1);

namespace Telnyx\SttIntegrations;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;

/**
 * One model an engine offers, with the languages it supports.
 *
 * @phpstan-type CommunitySttEngineModelShape = array{
 *   name: string, supportedLanguages?: list<string>|null
 * }
 */
final class CommunitySttEngineModel implements BaseModel
{
    /** @use SdkModel<CommunitySttEngineModelShape> */
    use SdkModel;

    /**
     * The model's name, sent by callers as `model` and to your engine as the `model` connect parameter. 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit.
     */
    #[Required]
    public string $name;

    /**
     * The languages this model supports. Omit or leave empty for no restriction. A model's languages are its own.
     *
     * @var list<string>|null $supportedLanguages
     */
    #[Optional('supported_languages', list: 'string')]
    public ?array $supportedLanguages;

    /**
     * `new CommunitySttEngineModel()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CommunitySttEngineModel::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CommunitySttEngineModel)->withName(...)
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
     * @param list<string>|null $supportedLanguages
     */
    public static function with(
        string $name,
        ?array $supportedLanguages = null
    ): self {
        $self = new self;

        $self['name'] = $name;

        null !== $supportedLanguages && $self['supportedLanguages'] = $supportedLanguages;

        return $self;
    }

    /**
     * The model's name, sent by callers as `model` and to your engine as the `model` connect parameter. 1-32 characters: lowercase letters, digits, hyphens, underscores and dots, starting with a letter or digit.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The languages this model supports. Omit or leave empty for no restriction. A model's languages are its own.
     *
     * @param list<string> $supportedLanguages
     */
    public function withSupportedLanguages(array $supportedLanguages): self
    {
        $self = clone $this;
        $self['supportedLanguages'] = $supportedLanguages;

        return $self;
    }
}
