<?php

declare(strict_types=1);

namespace Telnyx\Services\Enterprises;

use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\Enterprises\Reputation\EnterpriseReputationPublicWrapped;
use Telnyx\Enterprises\Reputation\ReputationCheckFrequency;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Enterprises\ReputationContract;
use Telnyx\Services\Enterprises\Reputation\ExternalVerificationService;
use Telnyx\Services\Enterprises\Reputation\LoaService;
use Telnyx\Services\Enterprises\Reputation\NumbersService;
use Telnyx\Services\Enterprises\Reputation\RemediationService;

/**
 * Phone-number reputation monitoring (spam-score lookup and tracking).
 *
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class ReputationService implements ReputationContract
{
    /**
     * @api
     */
    public ReputationRawService $raw;

    /**
     * @api
     */
    public NumbersService $numbers;

    /**
     * @api
     */
    public LoaService $loa;

    /**
     * @api
     */
    public RemediationService $remediation;

    /**
     * @api
     */
    public ExternalVerificationService $externalVerification;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ReputationRawService($client);
        $this->numbers = new NumbersService($client);
        $this->loa = new LoaService($client);
        $this->remediation = new RemediationService($client);
        $this->externalVerification = new ExternalVerificationService($client);
    }

    /**
     * @api
     *
     * Phone Number Reputation tracks how your outbound caller-IDs are perceived (spam risk, engagement, etc.) across the call-screening ecosystem. This endpoint reads the enterprise-level settings: whether the product is enabled, the refresh cadence, and the stored Letter of Authorization document id.
     *
     * Returns `404` if reputation has never been enabled for this enterprise.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $enterpriseID,
        RequestOptions|array|null $requestOptions = null
    ): EnterpriseReputationPublicWrapped {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($enterpriseID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Disable Phone Number Reputation. All registered numbers are de-registered as a cascade. The enterprise itself is unaffected. Returns `204` on success, `404` if reputation is not enabled for this enterprise.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function disable(
        string $enterpriseID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->disable($enterpriseID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Activate Phone Number Reputation for the given enterprise. Requires an uploaded Letter of Authorization document (the `loa_document_id` references the Telnyx Documents API) and a refresh-frequency selection. After activation, individual phone numbers can be registered via `POST .../reputation/numbers`.
     *
     * **Prerequisite**: the calling user must have agreed to the Phone Number Reputation Terms of Service (`POST /terms_of_service/number_reputation/agree`).
     *
     * Failure modes:
     * - `403` - Phone Number Reputation Terms of Service not accepted.
     * - `404` - enterprise does not exist or does not belong to your account.
     * - `400` - reputation already enabled for this enterprise.
     * - `400` - `loa_template_version` is not a known Telnyx reputation LOA template name (error code `10015`, `detail` lists the accepted names).
     * - `422` - `loa_document_id` missing or `check_frequency` invalid.
     *
     * **Pricing:** This is a billable action. See https://telnyx.com/pricing/numbers for current pricing.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param string $loaDocumentID Id of the signed Letter of Authorization document, returned by the Telnyx Documents API after upload (upload via `POST /v2/documents`; see https://developers.telnyx.com/api/documents).
     * @param ReputationCheckFrequency|value-of<ReputationCheckFrequency> $checkFrequency how often Telnyx refreshes the stored reputation data for this enterprise's registered numbers
     * @param string $loaTemplateVersion Name of the Telnyx LOA form the document was generated from, as returned in `template_version` by `GET .../reputation/loa` at the time you rendered it. Copy that value; do not hard-code a form name. Recorded with the document so Telnyx knows which form was signed. Omit when uploading a letter that was not generated by Telnyx. `400` (error code `10015`) when the value is not a known Telnyx reputation LOA template name.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enable(
        string $enterpriseID,
        string $loaDocumentID,
        ReputationCheckFrequency|string|null $checkFrequency = null,
        ?string $loaTemplateVersion = null,
        RequestOptions|array|null $requestOptions = null,
    ): EnterpriseReputationPublicWrapped {
        $params = array_filter(
            [
                'loaDocumentID' => $loaDocumentID,
                'checkFrequency' => $checkFrequency ?? Omitted::VALUE,
                'loaTemplateVersion' => $loaTemplateVersion ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enable($enterpriseID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update how often Telnyx refreshes the reputation data for this enterprise's registered numbers. The new frequency takes effect on the next scheduled refresh.
     *
     * The enterprise's reputation must be in `approved` status. A request made while the status is `pending` is rejected with `400 Bad Request`.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param ReputationCheckFrequency|value-of<ReputationCheckFrequency> $checkFrequency how often Telnyx refreshes the stored reputation data for this enterprise's registered numbers
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateFrequency(
        string $enterpriseID,
        ReputationCheckFrequency|string $checkFrequency,
        RequestOptions|array|null $requestOptions = null,
    ): EnterpriseReputationPublicWrapped {
        $params = ['checkFrequency' => $checkFrequency];

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateFrequency($enterpriseID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Set the HTTPS URL that receives number-ownership events for this enterprise: `number_reputation.number.flagged`, `number_reputation.number.removed` and `number_reputation.external_verification.status_changed`. Send `webhook_url: null` to stop receiving them.
     *
     * @param string $enterpriseID The enterprise id. Lowercase UUID.
     * @param string|null $webhookURL HTTPS URL on a publicly routable host. Send `null` to stop receiving number-ownership events.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateWebhook(
        string $enterpriseID,
        ?string $webhookURL,
        RequestOptions|array|null $requestOptions = null,
    ): EnterpriseReputationPublicWrapped {
        $params = array_filter(
            ['webhookURL' => $webhookURL ?? Omitted::VALUE],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateWebhook($enterpriseID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
