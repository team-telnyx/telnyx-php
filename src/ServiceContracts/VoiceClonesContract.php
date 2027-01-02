<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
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
 * @phpstan-import-type VoiceCloneRequestShape from \Telnyx\VoiceClones\VoiceCloneCreateParams\VoiceCloneRequest
 * @phpstan-import-type VoiceCloneUploadRequestShape from \Telnyx\VoiceClones\VoiceCloneCreateFromUploadParams\VoiceCloneUploadRequest
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface VoiceClonesContract
{
    /**
     * @api
     *
     * @param VoiceCloneRequestShape $voiceCloneRequest request body for creating a voice clone from an existing voice design
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        TelnyxDesignClone|array|MinimaxDesignClone $voiceCloneRequest,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceCloneResponse;

    /**
     * @api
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
    ): VoiceCloneResponse;

    /**
     * @api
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
    ): DefaultFlatPagination;

    /**
     * @api
     *
     * @param string $id the voice clone UUID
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
     * @param VoiceCloneUploadRequestShape $voiceCloneUploadRequest Multipart form data for creating a voice clone from a direct audio upload. Maximum file size: 20MB.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createFromUpload(
        TelnyxQwen3TtsClone|array|TelnyxUltraClone|TelnyxBayanClone|MinimaxClone|ResembleClone $voiceCloneUploadRequest,
        RequestOptions|array|null $requestOptions = null,
    ): VoiceCloneResponse;

    /**
     * @api
     *
     * @param string $id the voice clone UUID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function downloadSample(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): string;

    /**
     * @api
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
    ): VoiceCloneResponse;
}
