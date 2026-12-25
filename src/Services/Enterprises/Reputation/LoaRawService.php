<?php

declare(strict_types=1);

namespace Telnyx\Services\Enterprises\Reputation;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Enterprises\Reputation\EnterpriseReputationPublicWrapped;
use Telnyx\Enterprises\Reputation\Loa\LoaListResponse;
use Telnyx\Enterprises\Reputation\Loa\LoaRenderParams;
use Telnyx\Enterprises\Reputation\Loa\LoaRenderParams\Agent;
use Telnyx\Enterprises\Reputation\Loa\LoaRenderParams\Signature;
use Telnyx\Enterprises\Reputation\Loa\LoaUpdateParams;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Enterprises\Reputation\LoaRawContract;

/**
 * Phone-number reputation monitoring (spam-score lookup and tracking).
 *
 * @phpstan-import-type AgentShape from \Telnyx\Enterprises\Reputation\Loa\LoaRenderParams\Agent
 * @phpstan-import-type SignatureShape from \Telnyx\Enterprises\Reputation\Loa\LoaRenderParams\Signature
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class LoaRawService implements LoaRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Point the enterprise's reputation settings at a new signed LOA document. This resets LOA approval to `pending` (and clears `loa_approved_at`); the new document must be approved before additional phone numbers can be added.
     *
     * Allowed while `loa_status` is `pending` or `rejected`. Once the LOA is `approved` the document is locked in, with one exception: when `loa_resign_required` is `true`, you may replace it with a document generated from a form that appoints Telnyx as RND Caller Agent (send its `loa_template_version`, see `GET .../reputation/loa`). That re-sign also resets `loa_status` to `pending`, so no numbers can be added until the new LOA is approved; `loa_resign_required` becomes `false` as soon as the new document is recorded, so ownership proof can be submitted right away.
     *
     * Failure modes:
     * - `400` - LOA already approved and the change is not a required re-sign ("The authorization document cannot be changed after it has been approved.").
     * - `400` - `loa_template_version` is not a known Telnyx reputation LOA template name (error code `10015`, `detail` lists the accepted names).
     * - `404` - enterprise does not exist, does not belong to your account, or reputation is not enabled.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param array{
     *   loaDocumentID: string, loaTemplateVersion?: string
     * }|LoaUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EnterpriseReputationPublicWrapped>
     *
     * @throws APIException
     */
    public function update(
        string $enterpriseID,
        array|LoaUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = LoaUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['enterprises/%1$s/reputation/loa', $enterpriseID],
            body: (object) $parsed,
            options: $options,
            convert: EnterpriseReputationPublicWrapped::class,
        );
    }

    /**
     * @api
     *
     * Describe the LOA form that `POST .../reputation/loa` renders today. `template_version` is the name of that form (the rendered PDF is named after it); send it back as `loa_template_version` when you enable reputation or replace the LOA with a document generated from that form. Always copy the value from this response rather than hard-coding a form name: the rendered form changes when Telnyx publishes a new version, and the value you send is recorded as the form that was signed. `rnd_caller_agent_appointment` tells you whether the form appoints Telnyx as the enterprise's Caller Agent for the FCC Reassigned Numbers Database (RND); a signed LOA with that appointment is required before phone numbers hosted with another provider can be verified (see `loa_resign_required` on the reputation settings).
     *
     * Failure modes:
     * - `403` - Phone Number Reputation Terms of Service not accepted.
     * - `404` - enterprise does not exist or does not belong to your account.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<LoaListResponse>
     *
     * @throws APIException
     */
    public function list(
        string $enterpriseID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['enterprises/%1$s/reputation/loa', $enterpriseID],
            options: $requestOptions,
            convert: LoaListResponse::class,
        );
    }

    /**
     * @api
     *
     * Render the LOA for this enterprise as a PDF. The enterprise identity, address, and authorized-representative contact are taken from the enterprise record; the optional `agent` block is supplied only when a third-party partner manages the numbers. The response is the PDF itself (unsigned unless a `signature` is provided). Sign it and upload it to the Telnyx Documents API (`POST /v2/documents`, see https://developers.telnyx.com/api/documents) to obtain the `loa_document_id` required by `POST .../reputation`. `GET .../reputation/loa` tells you which form is rendered; pass its `template_version` as `loa_template_version` together with the `loa_document_id`.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param array{
     *   agent?: Agent|AgentShape, signature?: Signature|SignatureShape
     * }|LoaRenderParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function render(
        string $enterpriseID,
        array|LoaRenderParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = LoaRenderParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['enterprises/%1$s/reputation/loa', $enterpriseID],
            headers: ['Accept' => 'application/pdf'],
            body: (object) $parsed,
            options: $options,
            convert: 'string',
        );
    }
}
