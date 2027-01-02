<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\FileParam;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\VoiceSamples\VoiceSampleData;
use Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse;
use Telnyx\VoiceSamples\VoiceSampleListParams\Sort;
use Telnyx\VoiceSamples\VoiceSampleResponse;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\ModelID;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams\Provider;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface VoiceSamplesContract
{
    /**
     * @api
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
    ): VoiceSampleResponse;

    /**
     * @api
     *
     * @param string $id the voice sample UUID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): VoiceSampleResponse;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id the voice sample UUID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed;

    /**
     * @api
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
    ): VoiceSampleResponse;

    /**
     * @api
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
    ): string;

    /**
     * @api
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
    ): VoiceSampleGetReferenceResponse;
}
