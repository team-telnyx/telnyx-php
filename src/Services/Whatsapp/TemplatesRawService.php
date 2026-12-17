<?php

declare(strict_types=1);

namespace Telnyx\Services\Whatsapp;

use Telnyx\Client;
use Telnyx\Core\Contracts\BaseResponse;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\Whatsapp\TemplatesRawContract;
use Telnyx\Whatsapp\Templates\TemplateCreateParams;
use Telnyx\Whatsapp\Templates\TemplateCreateParams\Category;
use Telnyx\Whatsapp\Templates\TemplateListParams;
use Telnyx\Whatsapp\Templates\TemplateListParams\FilterCategory;
use Telnyx\Whatsapp\Templates\TemplateNewResponse;
use Telnyx\WhatsappTemplateData;

/**
 * Manage Whatsapp message templates.
 *
 * @phpstan-import-type ComponentShape from \Telnyx\Whatsapp\Templates\TemplateCreateParams\Component
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TemplatesRawService implements TemplatesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create a new WhatsApp message template. Templates must be approved by WhatsApp before they can be used in messages.
     *
     * @param array{
     *   category: Category|value-of<Category>,
     *   components: list<ComponentShape>,
     *   language: string,
     *   name: string,
     *   wabaID: string,
     * }|TemplateCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TemplateNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|TemplateCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'whatsapp/message_templates',
            body: (object) $parsed,
            options: $options,
            convert: TemplateNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Retrieve the WhatsApp message templates for your WhatsApp Business Accounts.
     *
     * @param array{
     *   filterCategory?: FilterCategory|value-of<FilterCategory>,
     *   filterSearch?: string,
     *   filterStatus?: string,
     *   filterWabaID?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     * }|TemplateListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultFlatPagination<WhatsappTemplateData>>
     *
     * @throws APIException
     */
    public function list(
        array|TemplateListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'whatsapp/message_templates',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'filterCategory' => 'filter[category]',
                    'filterSearch' => 'filter[search]',
                    'filterStatus' => 'filter[status]',
                    'filterWabaID' => 'filter[waba_id]',
                    'pageNumber' => 'page[number]',
                    'pageSize' => 'page[size]',
                ],
            ),
            options: $options,
            convert: WhatsappTemplateData::class,
            page: DefaultFlatPagination::class,
        );
    }
}
