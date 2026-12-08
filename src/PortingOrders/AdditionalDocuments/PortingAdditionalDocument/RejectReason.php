<?php

declare(strict_types=1);

namespace Telnyx\PortingOrders\AdditionalDocuments\PortingAdditionalDocument;

/**
 * Structured reason the document was rejected; null unless validation_status is rejected. other is used only for documents too large for automated processing (upload a smaller file or contact support).
 */
enum RejectReason: string
{
    case BLANK_OR_UNREADABLE = 'blank_or_unreadable';

    case UNSUPPORTED_FORMAT = 'unsupported_format';

    case CORRUPTED_FILE = 'corrupted_file';

    case DATA_MISMATCH = 'data_mismatch';

    case DOWNLOAD_FAILED = 'download_failed';

    case OTHER = 'other';
}
