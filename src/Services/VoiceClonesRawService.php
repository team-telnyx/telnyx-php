<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\VoiceClonesRawContract;
use Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams;
use Telnyx\VoiceClones\VoiceCloneCreateParams;
use Telnyx\VoiceClones\VoiceCloneData;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\ModelID;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\Provider;
use Telnyx\VoiceClones\VoiceCloneListParams;
use Telnyx\VoiceClones\VoiceCloneListParams\FilterModelID;
use Telnyx\VoiceClones\VoiceCloneListParams\FilterProvider;
use Telnyx\VoiceClones\VoiceCloneListParams\Sort;
use Telnyx\VoiceClones\VoiceCloneResponse;
use Telnyx\VoiceClones\VoiceCloneUpdateParams;
use Telnyx\VoiceClones\VoiceCloneUpdateParams\Gender;

/**
 * Capture and manage voice identities as clones for use in text-to-speech synthesis.
 *
 * @phpstan-import-type VoiceCloneRequestShape from \Telnyx\VoiceClones\VoiceCloneCreateParams\VoiceCloneRequest
 * @phpstan-import-type VoiceCloneUploadRequestShape from \Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class VoiceClonesRawService implements VoiceClonesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a new voice clone by capturing the voice identity of an existing voice design. The clone can then be used for text-to-speech synthesis.
     *
     * @param array{
     *   voiceCloneRequest: VoiceCloneRequestShape
     * }|VoiceCloneCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceCloneResponse>
     *
     * @throws APIException
     */
    public function create(
        array|VoiceCloneCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceCloneCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'voice_clones',
            body: (object) $parsed['voiceCloneRequest'],
            options: $options,
            convert: VoiceCloneResponse::class,
        );
    }

    /**
     * @api
     *
     * Updates the name, language, or gender of a voice clone.
     *
     * @param string $id the voice clone UUID
     * @param array{
     *   name: string, gender?: Gender|value-of<Gender>, language?: string
     * }|VoiceCloneUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceCloneResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|VoiceCloneUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceCloneUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['voice_clones/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: VoiceCloneResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a paginated list of voice clones belonging to the authenticated account.
     *
     * @param array{
     *   filterImportable?: bool,
     *   filterModelID?: FilterModelID|value-of<FilterModelID>,
     *   filterName?: string,
     *   filterProvider?: FilterProvider|value-of<FilterProvider>,
     *   filterVoiceSampleID?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   sort?: Sort|value-of<Sort>,
     * }|VoiceCloneListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<VoiceCloneData>>
     *
     * @throws APIException
     */
    public function list(
        array|VoiceCloneListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceCloneListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'voice_clones',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterImportable' => 'filter[importable]',
                    'filterModelID' => 'filter[model_id]',
                    'filterName' => 'filter[name]',
                    'filterProvider' => 'filter[provider]',
                    'filterVoiceSampleID' => 'filter[voice_sample_id]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: VoiceCloneData::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Permanently deletes a voice clone. This action cannot be undone.
     *
     * @param string $id the voice clone UUID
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
            path: ['voice_clones/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Creates a new voice clone by uploading an audio file directly. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum file size: 20MB. Reference audio is trimmed per model: Qwen3TTS, Bayan, and Resemble use the first 10 seconds, Ultra uses up to 60 seconds, and Minimax accepts 10 seconds to 5 minutes. Ultra clones return `202` with status `pending`; all other models return `201` with status `active`. Bayan clones require `ref_text` (the exact transcript of the reference audio) and support `ar` (default) and `en` only. Resemble clones (`provider: resemble`) take `model_id` `Pro`, `Turbo`, or `Urdu`.
     *
     * @param array{
     *   voiceCloneUploadRequest: VoiceCloneUploadRequestShape
     * }|VoiceCloneCreateFromUploadParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceCloneResponse>
     *
     * @throws APIException
     */
    public function createFromUpload(
        array|VoiceCloneCreateFromUploadParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceCloneCreateFromUploadParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'voice_clones/from_upload',
            headers: ['Content-Type' => 'multipart/form-data'],
            body: (object) $parsed['voiceCloneUploadRequest'],
            options: $options,
            convert: VoiceCloneResponse::class,
        );
    }

    /**
     * @api
     *
     * Downloads the WAV audio sample that was used to create the voice clone.
     *
     * @param string $id the voice clone UUID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function downloadSample(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['voice_clones/%1$s/sample', $id],
            headers: ['Accept' => 'audio/wav'],
            options: $requestOptions,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Clones a stored voice sample with any provider and model. The sample is cut per model: 10 seconds, cut at a pause for Qwen3TTS, Bayan, and Resemble; up to 60 seconds for Ultra; as is for Minimax. For models that use a transcript (Qwen3TTS, Bayan), `ref_text` is transcribed from that exact cut unless given. Automatic transcription is available only in US data locality; elsewhere, Bayan clones require `ref_text`. Preview the cut and its transcript with `GET /voice_samples/{id}/reference`. Ultra clones return `202` with status `pending`; all other models return `201` with status `active`.
     *
     * @param array{
     *   name: string,
     *   voiceSampleID: string,
     *   gender?: VoiceCloneFromSampleParams\Gender|value-of<VoiceCloneFromSampleParams\Gender>,
     *   label?: string,
     *   language?: string,
     *   modelID?: ModelID|value-of<ModelID>,
     *   provider?: Provider|value-of<Provider>,
     *   refText?: string,
     * }|VoiceCloneFromSampleParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceCloneResponse>
     *
     * @throws APIException
     */
    public function fromSample(
        array|VoiceCloneFromSampleParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceCloneFromSampleParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'voice_clones/from_sample',
            body: (object) $parsed,
            options: $options,
            convert: VoiceCloneResponse::class,
        );
    }
}
