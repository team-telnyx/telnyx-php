<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\VoiceClonesContract;
use Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest\MinimaxClone;
use Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest\ResembleClone;
use Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest\TelnyxBayanClone;
use Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest\TelnyxQwen3TtsClone;
use Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest\TelnyxUltraClone;
use Telnyx\VoiceClones\VoiceCloneCreateParams\VoiceCloneRequest\MinimaxDesignClone;
use Telnyx\VoiceClones\VoiceCloneCreateParams\VoiceCloneRequest\TelnyxDesignClone;
use Telnyx\VoiceClones\VoiceCloneData;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\ModelID;
use Telnyx\VoiceClones\VoiceCloneFromSampleParams\Provider;
use Telnyx\VoiceClones\VoiceCloneListParams\FilterModelID;
use Telnyx\VoiceClones\VoiceCloneListParams\FilterProvider;
use Telnyx\VoiceClones\VoiceCloneListParams\Sort;
use Telnyx\VoiceClones\VoiceCloneResponse;
use Telnyx\VoiceClones\VoiceCloneUpdateParams\Gender;

/**
 * Capture and manage voice identities as clones for use in text-to-speech synthesis.
 *
 * @phpstan-import-type VoiceCloneRequestShape from \Telnyx\VoiceClones\VoiceCloneCreateParams\VoiceCloneRequest
 * @phpstan-import-type VoiceCloneUploadRequestShape from \Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class VoiceClonesService implements VoiceClonesContract
{
    /**
     * @api
     */
    public VoiceClonesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new VoiceClonesRawService($client);
    }

    /**
     * @api
     *
     * Creates a new voice clone by capturing the voice identity of an existing voice design. The clone can then be used for text-to-speech synthesis.
     *
     * @param VoiceCloneRequestShape $voiceCloneRequest request body for creating a voice clone from an existing voice design
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        TelnyxDesignClone|array|MinimaxDesignClone $voiceCloneRequest,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceCloneResponse {
        $params = ['voiceCloneRequest' => $voiceCloneRequest];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates the name, language, or gender of a voice clone.
     *
     * @param string $id the voice clone UUID
     * @param string $name new name for the voice clone
     * @param Gender|value-of<Gender> $gender updated gender for the voice clone
     * @param string $language updated ISO 639-1 language code or `auto`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $name,
        Gender|string|null $gender = null,
        ?string $language = null,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceCloneResponse {
        $params = array_filter(
            [
                'name' => $name,
                'gender' => $gender ?? Omitted::VALUE,
                'language' => $language ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns a paginated list of voice clones belonging to the authenticated account.
     *
     * @param bool $filterImportable when `true`, only voice clones that `POST /voice_samples/from_clone` accepts: uploaded clones with their own stored audio that do not back a voice sample yet
     * @param FilterModelID|value-of<FilterModelID> $filterModelID Filter by TTS model. Case-insensitive.
     * @param string $filterName case-insensitive substring filter on the name field
     * @param FilterProvider|value-of<FilterProvider> $filterProvider Filter by voice synthesis provider. Case-insensitive.
     * @param string $filterVoiceSampleID Only voice clones created from, or turned into, this voice sample. A malformed ID returns an empty list.
     * @param int $pageNumber page number for pagination (1-based)
     * @param int $pageSize number of results per page
     * @param Sort|value-of<Sort> $sort Sort order. Prefix with `-` for descending. Defaults to `-created_at`.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<VoiceCloneData>
     *
     * @throws APIException
     */
    public function list(
        ?bool $filterImportable = null,
        FilterModelID|string|null $filterModelID = null,
        ?string $filterName = null,
        FilterProvider|string|null $filterProvider = null,
        ?string $filterVoiceSampleID = null,
        int $pageNumber = 1,
        int $pageSize = 20,
        Sort|string $sort = '-created_at',
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'filterImportable' => $filterImportable ?? Omitted::VALUE,
                'filterModelID' => $filterModelID ?? Omitted::VALUE,
                'filterName' => $filterName ?? Omitted::VALUE,
                'filterProvider' => $filterProvider ?? Omitted::VALUE,
                'filterVoiceSampleID' => $filterVoiceSampleID ?? Omitted::VALUE,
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
     * Permanently deletes a voice clone. This action cannot be undone.
     *
     * @param string $id the voice clone UUID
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
     * Creates a new voice clone by uploading an audio file directly. Supported formats: WAV, MP3, FLAC, OGG, M4A. Maximum file size: 20MB. Reference audio is trimmed per model: Qwen3TTS, Bayan, and Resemble use the first 10 seconds, Ultra uses up to 60 seconds, and Minimax accepts 10 seconds to 5 minutes. Ultra clones return `202` with status `pending`; all other models return `201` with status `active`. Bayan clones require `ref_text` (the exact transcript of the reference audio) and support `ar` (default) and `en` only. Resemble clones (`provider: resemble`) take `model_id` `Pro`, `Turbo`, or `Urdu`.
     *
     * @param VoiceCloneUploadRequestShape $voiceCloneUploadRequest Multipart form data for creating a voice clone from a direct audio upload. Maximum file size: 20MB.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createFromUpload(
        TelnyxQwen3TtsClone|array|TelnyxUltraClone|TelnyxBayanClone|MinimaxClone|ResembleClone $voiceCloneUploadRequest,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceCloneResponse {
        $params = ['voiceCloneUploadRequest' => $voiceCloneUploadRequest];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createFromUpload(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Downloads the WAV audio sample that was used to create the voice clone.
     *
     * @param string $id the voice clone UUID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function downloadSample(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): string {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->downloadSample($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Clones a stored voice sample with any provider and model. The sample is cut per model: 10 seconds, cut at a pause for Qwen3TTS, Bayan, and Resemble; up to 60 seconds for Ultra; as is for Minimax. For models that use a transcript (Qwen3TTS, Bayan), `ref_text` is transcribed from that exact cut unless given. Automatic transcription is available only in US data locality; elsewhere, Bayan clones require `ref_text`. Preview the cut and its transcript with `GET /voice_samples/{id}/reference`. Ultra clones return `202` with status `pending`; all other models return `201` with status `active`.
     *
     * @param string $name Name for the voice clone. Must not be blank and must be unique per organization and provider.
     * @param string $voiceSampleID UUID of the voice sample to clone from
     * @param \Telnyx\VoiceClones\VoiceCloneFromSampleParams\Gender|value-of<\Telnyx\VoiceClones\VoiceCloneFromSampleParams\Gender> $gender gender of the voice clone
     * @param string $label optional custom label describing the voice style
     * @param string $language Clone language. Defaults to the voice sample's language, mapped to the model's language code (for example `en` becomes `en-US` for Resemble `Pro`). A language the model doesn't support returns `422`.
     * @param ModelID|value-of<ModelID> $modelID Model to clone with. Valid `provider` and `model_id` pairs: `telnyx` with `Qwen3TTS`, `Ultra`, or `Bayan`; `minimax` with `speech-2.8-turbo`; `resemble` with `Pro`, `Turbo`, or `Urdu`. Any other pair returns `422`. Defaults to `Qwen3TTS` for `telnyx` or `speech-2.8-turbo` for `minimax`; required for `resemble`.
     * @param Provider|value-of<Provider> $provider Voice clone provider. Defaults to `telnyx`.
     * @param string $refText Exact transcript of this model's cut, overriding the automatic one. Preview the cut and its transcript with `GET /voice_samples/{id}/reference`. When omitted, the sample's own `ref_text` is used if the cut keeps the whole sample; otherwise the cut is transcribed automatically, in US data locality only. Bayan needs a transcript, so outside US data locality pass `ref_text` unless the sample's own `ref_text` applies.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function fromSample(
        string $name,
        string $voiceSampleID,
        \Telnyx\VoiceClones\VoiceCloneFromSampleParams\Gender|string|null $gender = null,
        ?string $label = null,
        ?string $language = null,
        ModelID|string|null $modelID = null,
        Provider|string $provider = 'telnyx',
        ?string $refText = null,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceCloneResponse {
        $params = array_filter(
            [
                'name' => $name,
                'voiceSampleID' => $voiceSampleID,
                'gender' => $gender ?? Omitted::VALUE,
                'label' => $label ?? Omitted::VALUE,
                'language' => $language ?? Omitted::VALUE,
                'modelID' => $modelID ?? Omitted::VALUE,
                'provider' => $provider,
                'refText' => $refText ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->fromSample(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
