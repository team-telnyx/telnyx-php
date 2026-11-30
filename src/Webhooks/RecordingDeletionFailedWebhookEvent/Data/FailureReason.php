<?php

declare(strict_types=1);

namespace Telnyx\Webhooks\RecordingDeletionFailedWebhookEvent\Data;

enum FailureReason: string
{
    case PROVIDER_ERROR_4XX = 'provider_error_4xx';

    case PROVIDER_ERROR_5XX = 'provider_error_5xx';

    case PROVIDER_ERROR_NETWORK = 'provider_error_network';

    case PROVIDER_DELETION_UNSUPPORTED = 'provider_deletion_unsupported';

    case STORAGE_ACCESS_DENIED = 'storage_access_denied';

    case STORAGE_UNAVAILABLE = 'storage_unavailable';

    case STORAGE_NOT_CONFIGURED = 'storage_not_configured';

    case RECORDING_LOOKUP_UNAVAILABLE = 'recording_lookup_unavailable';

    case EXPORT_PENDING = 'export_pending';

    case OBJECT_CHANGED = 'object_changed';

    case UNEXPECTED_OBJECT_KEY = 'unexpected_object_key';

    case SERVICE_DESTINATION_UNSUPPORTED = 'service_destination_unsupported';
}
