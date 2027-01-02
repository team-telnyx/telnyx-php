<?php

declare(strict_types=1);

namespace Telnyx\ServiceContracts;

use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\VoiceSamples\VoiceSampleCreateParams;
use Telnyx\VoiceSamples\VoiceSampleData;
use Telnyx\VoiceSamples\VoiceSampleFromCloneParams;
use Telnyx\VoiceSamples\VoiceSampleGetReferenceResponse;
use Telnyx\VoiceSamples\VoiceSampleListParams;
use Telnyx\VoiceSamples\VoiceSampleResponse;
use Telnyx\VoiceSamples\VoiceSampleRetrieveAudioParams;
use Telnyx\VoiceSamples\VoiceSampleRetrieveReferenceParams;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
interface VoiceSamplesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|VoiceSampleCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceSampleResponse>
     *
     * @throws APIException
     */
    public function create(
        array|VoiceSampleCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|VoiceSampleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<VoiceSampleData>>
     *
     * @throws APIException
     */
    public function list(
        array|VoiceSampleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|VoiceSampleFromCloneParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VoiceSampleResponse>
     *
     * @throws APIException
     */
    public function fromClone(
        array|VoiceSampleFromCloneParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the voice sample UUID
     * @param array<string,mixed>|VoiceSampleRetrieveAudioParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id the voice sample UUID
     * @param array<string,mixed>|VoiceSampleRetrieveReferenceParams $params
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
    ): BaseResponse;
}
