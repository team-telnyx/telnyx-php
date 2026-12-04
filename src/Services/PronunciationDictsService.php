<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\PronunciationDicts\PronunciationDictData;
use Telnyx\PronunciationDicts\PronunciationDictResponse;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\PronunciationDictsContract;

/**
 * Manage pronunciation dictionaries for text-to-speech synthesis. Dictionaries contain alias items (text replacement) and phoneme items (IPA pronunciation notation) that control how specific words are spoken.
 *
 * @phpstan-import-type PronunciationDictItemShape from \Telnyx\PronunciationDicts\PronunciationDictItem
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class PronunciationDictsService implements PronunciationDictsContract
{
    /**
     * @api
     */
    public PronunciationDictsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new PronunciationDictsRawService($client);
    }

    /**
     * @api
     *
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
     * @param list<PronunciationDictItemShape> $items List of pronunciation items (alias or phoneme type). 1-2,000 items. Each `text` must be unique, ignoring case.
     * @param string $name Human-readable name. Must be unique within the organization.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        array $items,
        string $name,
        RequestOptions|array|null $requestOptions = null
    ): PronunciationDictResponse {
        $params = ['items' => $items, 'name' => $name];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieve a single pronunciation dictionary by ID.
     *
     * @param string $id the UUID of the pronunciation dictionary
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): PronunciationDictResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update the name and/or items of an existing pronunciation dictionary. The item limits are the same as for create (maximum 2,000 items). Uses optimistic locking — if the dictionary was modified concurrently, the request returns 409 Conflict.
     *
     * @param string $id the UUID of the pronunciation dictionary
     * @param list<PronunciationDictItemShape> $items Updated list of pronunciation items (alias or phoneme type). 1-2,000 items. Each `text` must be unique, ignoring case.
     * @param string $name updated dictionary name
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?array $items = null,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): PronunciationDictResponse {
        $params = array_filter(
            ['items' => $items ?? Omitted::VALUE, 'name' => $name ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List all pronunciation dictionaries for the authenticated organization. Results are paginated using offset-based pagination.
     *
     * @param int $pageNumber Page number (1-based). Defaults to 1.
     * @param int $pageSize Number of results per page. Defaults to 20, maximum 250.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<PronunciationDictData>
     *
     * @throws APIException
     */
    public function list(
        int $pageNumber = 1,
        int $pageSize = 20,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = ['pageNumber' => $pageNumber, 'pageSize' => $pageSize];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Permanently delete a pronunciation dictionary.
     *
     * @param string $id the UUID of the pronunciation dictionary
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
