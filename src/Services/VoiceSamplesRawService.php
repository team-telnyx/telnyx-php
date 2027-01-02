<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\VoiceSamplesRawContract;
use Telnyx\VoiceSamples\VoiceSampleCreateParams;
use Telnyx\VoiceSamples\VoiceSampleData;
use Telnyx\VoiceSamples\VoiceSampleFromCloneParams;
use Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse;
use Telnyx\VoiceSamples\VoiceSampleListParams;
use Telnyx\VoiceSamples\VoiceSampleListParams\Sort;
use Telnyx\VoiceSamples\VoiceSampleResponse;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\ModelID;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\Provider;
use Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams;

/**
 * Store reusable reference recordings and clone them with any voice clone provider and model.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class VoiceSamplesRawService implements VoiceSamplesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Stores a reference recording that can seed voice clones for any provider and model. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum file size: 20MB. The audio is converted to 24 kHz mono WAV and trimmed to 60 seconds; each clone derives its own cut from it.
     *
     * @param array{
     *   audioFile: string|FileParam, language: string, name: string, refText?: string
     * }|VoiceSampleCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceSampleResponse>
     *
     * @throws APIException
     */
    public function create(
        array|VoiceSampleCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceSampleCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'voice_samples',
            headers: ['Content-Type' => 'multipart/form-data'],
            body: (object) $parsed,
            options: $options,
            convert: VoiceSampleResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a single voice sample by ID.
     *
     * @param string $id the voice sample UUID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceSampleResponse>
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
            path: ['voice_samples/%1$s', $id],
            options: $requestOptions,
            convert: VoiceSampleResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a paginated list of voice samples for the authenticated organization.
     *
     * @param array{
     *   filterName?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   sort?: Sort|value-of<Sort>,
     * }|VoiceSampleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<VoiceSampleData>>
     *
     * @throws APIException
     */
    public function list(
        array|VoiceSampleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceSampleListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'voice_samples',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterName' => 'filter[name]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: VoiceSampleData::class,
            page: DefaultFlatPagination::class,
        );
    }

    /**
     * @api
     *
     * Deletes the voice sample and its stored audio. Voice clones created from it keep working; their `voice_sample_id` becomes `null`. If the audio cannot be deleted, nothing is deleted and the request can be retried.
     *
     * @param string $id the voice sample UUID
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
            path: ['voice_samples/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Turns an existing uploaded voice clone's stored audio into a reusable voice sample and links the clone to it. The audio is the clone's processed copy (often 10 seconds), so the sample has `source: clone`.
     *
     * @param array{
     *   voiceCloneID: string, language?: string, name?: string, refText?: string
     * }|VoiceSampleFromCloneParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceSampleResponse>
     *
     * @throws APIException
     */
    public function fromClone(
        array|VoiceSampleFromCloneParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceSampleFromCloneParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'voice_samples/from_clone',
            body: (object) $parsed,
            options: $options,
            convert: VoiceSampleResponse::class,
        );
    }

    /**
     * @api
     *
     * Downloads the stored master recording (24 kHz mono WAV, at most 60 seconds). With `model_id`, returns the exact cut a voice clone with that model would use instead.
     *
     * @param string $id the voice sample UUID
     * @param array{
     *   language?: string,
     *   modelID?: ModelID|value-of<ModelID>,
     *   provider?: Provider|value-of<Provider>,
     * }|VoiceSampleRetrieveAudioParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieveAudio(
        string $id,
        array|VoiceSampleRetrieveAudioParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceSampleRetrieveAudioParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['voice_samples/%1$s/audio', $id],
            query: Util::array_transform_keys($parsed, ['modelID' => 'model_id']),
            headers: ['Accept' => 'audio/wav'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Returns the cut a voice clone with this model would use (listen to it with `GET /voice_samples/{id}/audio`, passing the `provider` and `model_id` returned here and the same `language`; without `model_id`, `/audio` returns the full recording instead) and, for models that use a transcript (Qwen3TTS, Bayan), the transcript of that cut. Listen, fix the text if needed, and pass it as `ref_text` to `POST /voice_clones/from_sample`.
     *
     * @param string $id the voice sample UUID
     * @param array{
     *   language?: string,
     *   modelID?: VoiceSampleRetrieveReferenceParams\ModelID|value-of<VoiceSampleRetrieveReferenceParams\ModelID>,
     *   provider?: VoiceSampleRetrieveReferenceParams\Provider|value-of<VoiceSampleRetrieveReferenceParams\Provider>,
     * }|VoiceSampleRetrieveReferenceParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceSampleGetReferenceResponse>
     *
     * @throws APIException
     */
    public function retrieveReference(
        string $id,
        array|VoiceSampleRetrieveReferenceParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VoiceSampleRetrieveReferenceParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['voice_samples/%1$s/reference', $id],
            query: Util::array_transform_keys($parsed, ['modelID' => 'model_id']),
            options: $options,
            convert: VoiceSampleGetReferenceResponse::class,
        );
    }
}
