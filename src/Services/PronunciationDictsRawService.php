<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\PronunciationDicts\PronunciationDictCreateParams;
use Telnyx\PronunciationDicts\PronunciationDictData;
use Telnyx\PronunciationDicts\PronunciationDictListParams;
use Telnyx\PronunciationDicts\PronunciationDictResponse;
use Telnyx\PronunciationDicts\PronunciationDictUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\PronunciationDictsRawContract;

/**
 * Manage pronunciation dictionaries for text-to-speech synthesis. Dictionaries contain alias items (text replacement) and phoneme items (IPA pronunciation notation) that control how specific words are spoken.
 *
 * @phpstan-import-type PronunciationDictItemShape from \Telnyx\PronunciationDicts\PronunciationDictItem
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class PronunciationDictsRawService implements PronunciationDictsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   items: list<PronunciationDictItemShape>, name: string
     * }|PronunciationDictCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PronunciationDictResponse>
     *
     * @throws APIException
     */
    public function create(
        array|PronunciationDictCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PronunciationDictCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'pronunciation_dicts',
            body: (object) $parsed,
            options: $options,
            convert: PronunciationDictResponse::class,
        );
    }

    /**
     * @api
     *
     * Retrieve a single pronunciation dictionary by ID.
     *
     * @param string $id the UUID of the pronunciation dictionary
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PronunciationDictResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['pronunciation_dicts/%1$s', $id],
            options: $requestOptions,
            convert: PronunciationDictResponse::class,
        );
    }

    /**
     * @api
     *
     * Update the name and/or items of an existing pronunciation dictionary. The item limits are the same as for create (maximum 2,000 items). Uses optimistic locking — if the dictionary was modified concurrently, the request returns 409 Conflict.
     *
     * @param string $id the UUID of the pronunciation dictionary
     * @param array{
     *   items?: list<PronunciationDictItemShape>, name?: string
     * }|PronunciationDictUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PronunciationDictResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|PronunciationDictUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PronunciationDictUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['pronunciation_dicts/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: PronunciationDictResponse::class,
        );
    }

    /**
     * @api
     *
     * List all pronunciation dictionaries for the authenticated organization. Results are paginated using offset-based pagination.
     *
     * @param array{
     *   pageNumber?: int, pageSize?: int
     * }|PronunciationDictListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<PronunciationDictData>>
     *
     * @throws APIException
     */
    public function list(
        array|PronunciationDictListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PronunciationDictListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'pronunciation_dicts',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page[number]', 'pageSize' => 'page[size]']
            ),
            options: $options,
            convert: PronunciationDictData::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Permanently delete a pronunciation dictionary.
     *
     * @param string $id the UUID of the pronunciation dictionary
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['pronunciation_dicts/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }
}
