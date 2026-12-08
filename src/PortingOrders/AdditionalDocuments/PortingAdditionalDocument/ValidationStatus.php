<?php

declare(strict_types=1);

namespace Telnyx\PortingOrders\AdditionalDocuments\PortingAdditionalDocument;

/**
 * Document validation outcome. pending: the document passed sync checks and awaits a possible async AI verdict, or sync validation failed open on a newly inserted row (transient download error or unexpected exception — sync checks not known to have passed). An async verdict is possible only when the porting order is not in draft status, the document_validation_worker feature flag is enabled, the document type is invoice or csr, the row is not a re-upload conflict, and enqueue succeeded — otherwise the row keeps its sync verdict (pending stays pending; rejected stays rejected). Sync validation produces only pending or rejected; validated and validated_with_warnings are produced exclusively by the async validator. rejected is the document's most recent validation outcome — fix per reject_details and re-upload under a NEW document_id (re-posting the same porting_order_id + document_id + document_type is a conflict: the stored verdict is preserved and no new validation is enqueued) — and is not guaranteed permanent: a later successful async pass can overwrite it. Transient async download failures preserve the stored verdict.
 */
enum ValidationStatus: string
{
    case PENDING = 'pending';

    case VALIDATED = 'validated';

    case VALIDATED_WITH_WARNINGS = 'validated_with_warnings';

    case REJECTED = 'rejected';
}
