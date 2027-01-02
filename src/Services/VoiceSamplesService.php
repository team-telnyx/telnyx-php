<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\VoiceSamplesContract;
use Telnyx\VoiceSamples\VoiceSampleData;
use Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse;
use Telnyx\VoiceSamples\VoiceSampleListParams\Sort;
use Telnyx\VoiceSamples\VoiceSampleResponse;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\ModelID;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\Provider;

/**
 * Store reusable reference recordings and clone them with any voice clone provider and model.
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class VoiceSamplesService implements VoiceSamplesContract
{
    /**
     * @api
     */
    public VoiceSamplesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new VoiceSamplesRawService($client);
    }

    /**
     * @api
     *
     * Stores a reference recording that can seed voice clones for any provider and model. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum file size: 20MB. The audio is converted to 24 kHz mono WAV and trimmed to 60 seconds; each clone derives its own cut from it.
     *
     * @param string|FileParam $audioFile Reference audio file. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum size: 20MB. Trimmed to 60 seconds.
     * @param string $language ISO 639-1 language spoken in the sample (for example `en` or `ar`). Must be supported by at least one voice clone model. A regional code such as `en-US` is stored as its base code (`en`); each voice clone maps it to its model's form.
     * @param string $name Name of the voice sample. Must not be blank and must be unique per organization.
     * @param string $refText optional exact transcript of the uploaded audio
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string|FileParam $audioFile,
        string $language,
        string $name,
        ?string $refText = null,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceSampleResponse {
        $params = array_filter(
            [
                'audioFile' => $audioFile,
                'language' => $language,
                'name' => $name,
                'refText' => $refText ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns a single voice sample by ID.
     *
     * @param string $id the voice sample UUID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): VoiceSampleResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns a paginated list of voice samples for the authenticated organization.
     *
     * @param string $filterName case-insensitive substring filter on the name field
     * @param int $pageNumber page number for pagination (1-based)
     * @param int $pageSize number of results per page
     * @param Sort|value-of<Sort> $sort Sort order. Prefix with `-` for descending. Defaults to `-created_at`.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<VoiceSampleData>
     *
     * @throws APIException
     */
    public function list(
        ?string $filterName = null,
        int $pageNumber = 1,
        int $pageSize = 20,
        Sort|string $sort = '-created_at',
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterName' => $filterName ?? Omitted::VALUE,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'sort' => $sort,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes the voice sample and its stored audio. Voice clones created from it keep working; their `voice_sample_id` becomes `null`. If the audio cannot be deleted, nothing is deleted and the request can be retried.
     *
     * @param string $id the voice sample UUID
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

    /**
     * @api
     *
     * Turns an existing uploaded voice clone's stored audio into a reusable voice sample and links the clone to it. The audio is the clone's processed copy (often 10 seconds), so the sample has `source: clone`.
     *
     * @param string $voiceCloneID UUID of an uploaded voice clone of this organization
     * @param string $language ISO 639-1 language of the audio. Defaults to the clone's language; required when the clone's language is `auto` or unset.
     * @param string $name Name of the voice sample. Must be unique per organization. Defaults to the clone's name.
     * @param string $refText optional exact transcript of the clone's stored audio
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function fromClone(
        string $voiceCloneID,
        ?string $language = null,
        ?string $name = null,
        ?string $refText = null,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceSampleResponse {
        $params = array_filter(
            [
                'voiceCloneID' => $voiceCloneID,
                'language' => $language ?? Omitted::VALUE,
                'name' => $name ?? Omitted::VALUE,
                'refText' => $refText ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->fromClone(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Downloads the stored master recording (24 kHz mono WAV, at most 60 seconds). With `model_id`, returns the exact cut a voice clone with that model would use instead.
     *
     * @param string $id the voice sample UUID
     * @param string $language Clone language to check against the target model, as on `POST /voice_clones/from_sample`. Defaults to the voice sample's language, mapped to the model's language code. A language the model doesn't support returns `422` with `source.pointer` `/language`. On `/audio`, ignored without `model_id`.
     * @param ModelID|value-of<ModelID> $modelID Target voice clone model. Must match `provider`: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. On `/reference`, defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`. On `/audio`, omit it to download the full stored recording.
     * @param Provider|value-of<Provider> $provider Provider of the target model. Defaults to `telnyx`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveAudio(
        string $id,
        ?string $language = null,
        ModelID|string|null $modelID = null,
        Provider|string $provider = 'telnyx',
        RequestOptions|array|null $requestOptions = null,
    ): string {
        $params = array_filter(
            [
                'language' => $language ?? Omitted::VALUE,
                'modelID' => $modelID ?? Omitted::VALUE,
                'provider' => $provider,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveAudio($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the cut a voice clone with this model would use (listen to it with `GET /voice_samples/{id}/audio`, passing the `provider` and `model_id` returned here and the same `language`; without `model_id`, `/audio` returns the full recording instead) and, for models that use a transcript (Qwen3TTS, Bayan), the transcript of that cut. Listen, fix the text if needed, and pass it as `ref_text` to `POST /voice_clones/from_sample`.
     *
     * @param string $id the voice sample UUID
     * @param string $language Clone language to check against the target model, as on `POST /voice_clones/from_sample`. Defaults to the voice sample's language, mapped to the model's language code. A language the model doesn't support returns `422` with `source.pointer` `/language`. On `/audio`, ignored without `model_id`.
     * @param \Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\ModelID|value-of<\Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\ModelID> $modelID Target voice clone model. Must match `provider`: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. On `/reference`, defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`. On `/audio`, omit it to download the full stored recording.
     * @param \Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\Provider|value-of<\Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\Provider> $provider Provider of the target model. Defaults to `telnyx`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveReference(
        string $id,
        ?string $language = null,
        \Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\ModelID|string|null $modelID = null,
        \Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams\Provider|string $provider = 'telnyx',
        RequestOptions|array|null $requestOptions = null,
    ): VoiceSampleGetReferenceResponse {
        $params = array_filter(
            [
                'language' => $language ?? Omitted::VALUE,
                'modelID' => $modelID ?? Omitted::VALUE,
                'provider' => $provider,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveReference($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
