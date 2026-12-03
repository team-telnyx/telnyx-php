<?php

declare(strict_types=1);

namespace Telnyx\PronunciationDicts;

use Telnyx\Core\Attributes\Required;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Concerns\SdkParams;
use Telnyx\Core\Contracts\BaseModel;

/**
 * Create a new pronunciation dictionary for the authenticated organization. Each dictionary contains a list of items that control how specific words are spoken. Items can be alias type (text replacement) or phoneme type (IPA pronunciation notation).
 *
 * As an alternative to providing items directly as JSON, you can upload a dictionary file (PLS/XML or plain text format, max 20 MiB) using multipart/form-data. PLS files use the standard W3C Pronunciation Lexicon Specification XML format. Text files use a line-based format: `word=alias` for aliases, `word:/phoneme/` for IPA phonemes.
 *
 * PLS import rules:
 * - A `<lexeme>` with several `<grapheme>` elements becomes one item per grapheme, each with the lexeme's alias or phoneme. Graphemes in one lexeme that differ only by case become one item.
 * - The item limit counts items after this expansion.
 * - The same grapheme (ignoring case) in two lexemes returns 422.
 * - A lexeme with more than one `<alias>`, more than one `<phoneme>`, or both an alias and a phoneme returns 422.
 * - An element nested inside `<grapheme>`, `<alias>` or `<phoneme>` returns 422.
 * - A file with a `DOCTYPE` declaration returns 422.
 *
 * Limits:
 * - Maximum 5,000 dictionaries per organization
 * - Maximum 2,000 items per dictionary
 * - Text: 1-200 characters and at most 1,600 bytes (UTF-8)
 * - Alias/phoneme value: 1-500 characters and at most 4,000 bytes (UTF-8)
 * - File upload: max 20 MiB (20,971,520 bytes)
 *
 * @see Telnyx\Services\PronunciationDictsService::create()
 *
 * @phpstan-import-type PronunciationDictItemVariants from \Telnyx\PronunciationDicts\PronunciationDictItem
 * @phpstan-import-type PronunciationDictItemShape from \Telnyx\PronunciationDicts\PronunciationDictItem
 *
 * @phpstan-type PronunciationDictCreateParamsShape = array{
 *   items: list<PronunciationDictItemShape>, name: string
 * }
 */
final class PronunciationDictCreateParams implements BaseModel
{
    /** @use SdkModel<PronunciationDictCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * List of pronunciation items (alias or phoneme type). 1-2,000 items. Each `text` must be unique, ignoring case.
     *
     * @var list<PronunciationDictItemVariants> $items
     */
    #[Required(list: PronunciationDictItem::class)]
    public array $items;

    /**
     * Human-readable name. Must be unique within the organization.
     */
    #[Required]
    public string $name;

    /**
     * `new PronunciationDictCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PronunciationDictCreateParams::with(items: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PronunciationDictCreateParams)->withItems(...)->withName(...)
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
     * @param list<PronunciationDictItemShape> $items
     */
    public static function with(array $items, string $name): self
    {
        $self = new self;

        $self['items'] = $items;
        $self['name'] = $name;

        return $self;
    }

    /**
     * List of pronunciation items (alias or phoneme type). 1-2,000 items. Each `text` must be unique, ignoring case.
     *
     * @param list<PronunciationDictItemShape> $items
     */
    public function withItems(array $items): self
    {
        $self = clone $this;
        $self['items'] = $items;

        return $self;
    }

    /**
     * Human-readable name. Must be unique within the organization.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
