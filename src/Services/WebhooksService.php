<?php

declare(strict_types=1);

namespace Telnyx\Services;

use Telnyx\Client;
use Telnyx\Core\Conversion;
use Telnyx\Core\Exceptions\WebhookException;
use Telnyx\Core\Exceptions\WebhookVerificationException;
use Telnyx\Core\Util;
use Telnyx\Lib\WebhookVerification;
use Telnyx\ServiceContracts\WebhooksContract;
use Telnyx\Webhooks\ArtifactCompletedWebhookEvent;
use Telnyx\Webhooks\ArtifactFailedWebhookEvent;
use Telnyx\Webhooks\CallAIGatherEndedWebhookEvent;
use Telnyx\Webhooks\CallAIGatherMessageHistoryUpdatedWebhookEvent;
use Telnyx\Webhooks\CallAIGatherPartialResultsWebhookEvent;
use Telnyx\Webhooks\CallAnalyzedWebhookEvent;
use Telnyx\Webhooks\CallAnsweredWebhookEvent;
use Telnyx\Webhooks\CallBridgedWebhookEvent;
use Telnyx\Webhooks\CallConversationCreatedWebhookEvent;
use Telnyx\Webhooks\CallConversationEndedWebhookEvent;
use Telnyx\Webhooks\CallConversationInsightsGeneratedWebhookEvent;
use Telnyx\Webhooks\CallConversationMessagesAddedWebhookEvent;
use Telnyx\Webhooks\CallConversationStartFailedWebhookEvent;
use Telnyx\Webhooks\CallCostWebhookEvent;
use Telnyx\Webhooks\CallDeepfakeDetectionErrorWebhookEvent;
use Telnyx\Webhooks\CallDeepfakeDetectionResultWebhookEvent;
use Telnyx\Webhooks\CallDtmfReceivedWebhookEvent;
use Telnyx\Webhooks\CallEnqueuedWebhookEvent;
use Telnyx\Webhooks\CallForkStartedWebhookEvent;
use Telnyx\Webhooks\CallForkStoppedWebhookEvent;
use Telnyx\Webhooks\CallGatherEndedWebhookEvent;
use Telnyx\Webhooks\CallHangupWebhookEvent;
use Telnyx\Webhooks\CallHoldWebhookEvent;
use Telnyx\Webhooks\CallInitiatedWebhookEvent;
use Telnyx\Webhooks\CallLeftQueueWebhookEvent;
use Telnyx\Webhooks\CallMachineDetectionEndedWebhookEvent;
use Telnyx\Webhooks\CallMachineGreetingEndedWebhookEvent;
use Telnyx\Webhooks\CallMachinePremiumCallScreeningDetectedWebhookEvent;
use Telnyx\Webhooks\CallMachinePremiumDetectionEndedWebhookEvent;
use Telnyx\Webhooks\CallMachinePremiumDetectionStartedWebhookEvent;
use Telnyx\Webhooks\CallMachinePremiumGreetingEndedWebhookEvent;
use Telnyx\Webhooks\CallPaymentCompletedWebhookEvent;
use Telnyx\Webhooks\CallPaymentProgressWebhookEvent;
use Telnyx\Webhooks\CallPlaybackEndedWebhookEvent;
use Telnyx\Webhooks\CallPlaybackStartedWebhookEvent;
use Telnyx\Webhooks\CallRecordingErrorWebhookEvent;
use Telnyx\Webhooks\CallRecordingSavedWebhookEvent;
use Telnyx\Webhooks\CallRecordingTranscriptionSavedWebhookEvent;
use Telnyx\Webhooks\CallReferCompletedWebhookEvent;
use Telnyx\Webhooks\CallReferFailedWebhookEvent;
use Telnyx\Webhooks\CallReferStartedWebhookEvent;
use Telnyx\Webhooks\CallSiprecFailedWebhookEvent;
use Telnyx\Webhooks\CallSiprecStartedWebhookEvent;
use Telnyx\Webhooks\CallSiprecStoppedWebhookEvent;
use Telnyx\Webhooks\CallSpeakEndedWebhookEvent;
use Telnyx\Webhooks\CallSpeakStartedWebhookEvent;
use Telnyx\Webhooks\CallStreamingFailedWebhookEvent;
use Telnyx\Webhooks\CallStreamingStartedWebhookEvent;
use Telnyx\Webhooks\CallStreamingStoppedWebhookEvent;
use Telnyx\Webhooks\CallUnholdWebhookEvent;
use Telnyx\Webhooks\CampaignStatusUpdate;
use Telnyx\Webhooks\ConferenceCreatedWebhookEvent;
use Telnyx\Webhooks\ConferenceEndedWebhookEvent;
use Telnyx\Webhooks\ConferenceFloorChanged;
use Telnyx\Webhooks\ConferenceParticipantJoinedWebhookEvent;
use Telnyx\Webhooks\ConferenceParticipantLeftWebhookEvent;
use Telnyx\Webhooks\ConferenceParticipantPlaybackEndedWebhookEvent;
use Telnyx\Webhooks\ConferenceParticipantPlaybackStartedWebhookEvent;
use Telnyx\Webhooks\ConferenceParticipantSpeakEndedWebhookEvent;
use Telnyx\Webhooks\ConferenceParticipantSpeakStartedWebhookEvent;
use Telnyx\Webhooks\ConferencePlaybackEndedWebhookEvent;
use Telnyx\Webhooks\ConferencePlaybackStartedWebhookEvent;
use Telnyx\Webhooks\ConferenceRecordingSavedWebhookEvent;
use Telnyx\Webhooks\ConferenceSpeakEndedWebhookEvent;
use Telnyx\Webhooks\ConferenceSpeakStartedWebhookEvent;
use Telnyx\Webhooks\DeliveryUpdateWebhookEvent;
use Telnyx\Webhooks\FaxDelivered;
use Telnyx\Webhooks\FaxFailed;
use Telnyx\Webhooks\FaxMediaProcessed;
use Telnyx\Webhooks\FaxQueued;
use Telnyx\Webhooks\FaxSendingStarted;
use Telnyx\Webhooks\HostedNumberOrderEventWebhookEvent;
use Telnyx\Webhooks\InboundMessageWebhookEvent;
use Telnyx\Webhooks\NumberOrderStatusUpdate;
use Telnyx\Webhooks\NumberReputationExternalVerificationStatusChangedWebhookEvent;
use Telnyx\Webhooks\NumberReputationNumberFlaggedWebhookEvent;
use Telnyx\Webhooks\NumberReputationNumberRemovedWebhookEvent;
use Telnyx\Webhooks\RecordingDeletedWebhookEvent;
use Telnyx\Webhooks\RecordingDeletionFailedWebhookEvent;
use Telnyx\Webhooks\RecordingExportedWebhookEvent;
use Telnyx\Webhooks\RecordingExportFailedWebhookEvent;
use Telnyx\Webhooks\ReplacedLinkClickWebhookEvent;
use Telnyx\Webhooks\SessionStatusChangedWebhookEvent;
use Telnyx\Webhooks\TranscriptCompletedWebhookEvent;
use Telnyx\Webhooks\TranscriptDeletedWebhookEvent;
use Telnyx\Webhooks\TranscriptionWebhookEvent;
use Telnyx\Webhooks\UnsafeUnwrapWebhookEvent;
use Telnyx\Webhooks\UnwrapWebhookEvent;
use Telnyx\Webhooks\WhatsappAccountUpdate;
use Telnyx\Webhooks\WhatsappMessageEcho;
use Telnyx\Webhooks\WhatsappWabaAddedWebhookEvent;

final class WebhooksService implements WebhooksContract
{
    // Use the WebhookVerification trait for ED25519 signature verification.
    // This trait provides verify() and doVerifySignature() methods.
    use WebhookVerification;

    /**
     * @api
     */
    public WebhooksRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new WebhooksRawService($client);
    }

    /**
     * @api
     *
     * Unwraps a webhook event from its JSON representation.
     *
     * @throws WebhookException
     */
    public function unsafeUnwrap(
        string $body
    ): CallAIGatherEndedWebhookEvent|CallAIGatherMessageHistoryUpdatedWebhookEvent|CallAIGatherPartialResultsWebhookEvent|ArtifactCompletedWebhookEvent|ArtifactFailedWebhookEvent|CallAnalyzedWebhookEvent|CallAnsweredWebhookEvent|CallBridgedWebhookEvent|CallConversationCreatedWebhookEvent|CallConversationEndedWebhookEvent|CallConversationInsightsGeneratedWebhookEvent|CallConversationMessagesAddedWebhookEvent|CallConversationStartFailedWebhookEvent|CallCostWebhookEvent|CallDeepfakeDetectionErrorWebhookEvent|CallDeepfakeDetectionResultWebhookEvent|CallDtmfReceivedWebhookEvent|CallEnqueuedWebhookEvent|CallForkStartedWebhookEvent|CallForkStoppedWebhookEvent|CallGatherEndedWebhookEvent|CallHangupWebhookEvent|CallHoldWebhookEvent|CallInitiatedWebhookEvent|CallLeftQueueWebhookEvent|CallMachineDetectionEndedWebhookEvent|CallMachineGreetingEndedWebhookEvent|CallMachinePremiumCallScreeningDetectedWebhookEvent|CallMachinePremiumDetectionEndedWebhookEvent|CallMachinePremiumDetectionStartedWebhookEvent|CallMachinePremiumGreetingEndedWebhookEvent|CallPaymentCompletedWebhookEvent|CallPaymentProgressWebhookEvent|CallPlaybackEndedWebhookEvent|CallPlaybackStartedWebhookEvent|CallRecordingErrorWebhookEvent|CallRecordingSavedWebhookEvent|CallRecordingTranscriptionSavedWebhookEvent|CallReferCompletedWebhookEvent|CallReferFailedWebhookEvent|CallReferStartedWebhookEvent|CallSiprecFailedWebhookEvent|CallSiprecStartedWebhookEvent|CallSiprecStoppedWebhookEvent|CallSpeakEndedWebhookEvent|CallSpeakStartedWebhookEvent|CallStreamingFailedWebhookEvent|CallStreamingStartedWebhookEvent|CallStreamingStoppedWebhookEvent|CallUnholdWebhookEvent|CampaignStatusUpdate|ConferenceCreatedWebhookEvent|ConferenceEndedWebhookEvent|ConferenceFloorChanged|ConferenceParticipantJoinedWebhookEvent|ConferenceParticipantLeftWebhookEvent|ConferenceParticipantPlaybackEndedWebhookEvent|ConferenceParticipantPlaybackStartedWebhookEvent|ConferenceParticipantSpeakEndedWebhookEvent|ConferenceParticipantSpeakStartedWebhookEvent|ConferencePlaybackEndedWebhookEvent|ConferencePlaybackStartedWebhookEvent|ConferenceRecordingSavedWebhookEvent|ConferenceSpeakEndedWebhookEvent|ConferenceSpeakStartedWebhookEvent|DeliveryUpdateWebhookEvent|FaxDelivered|FaxFailed|FaxMediaProcessed|FaxQueued|FaxSendingStarted|HostedNumberOrderEventWebhookEvent|InboundMessageWebhookEvent|NumberOrderStatusUpdate|NumberReputationExternalVerificationStatusChangedWebhookEvent|NumberReputationNumberFlaggedWebhookEvent|NumberReputationNumberRemovedWebhookEvent|RecordingDeletedWebhookEvent|RecordingDeletionFailedWebhookEvent|RecordingExportFailedWebhookEvent|RecordingExportedWebhookEvent|ReplacedLinkClickWebhookEvent|SessionStatusChangedWebhookEvent|TranscriptCompletedWebhookEvent|TranscriptDeletedWebhookEvent|TranscriptionWebhookEvent|WhatsappAccountUpdate|WhatsappMessageEcho|WhatsappWabaAddedWebhookEvent {
        try {
            $decoded = Util::decodeJson($body);

            // @phpstan-ignore return.type
            return Conversion::coerce(UnsafeUnwrapWebhookEvent::class, value: $decoded);
        } catch (\Throwable $e) {
            throw new WebhookException('Error parsing webhook body', previous: $e);
        }
    }

    /**
     * @api
     *
     * Unwraps a webhook event from its JSON representation.
     * Verifies the ED25519 signature before parsing.
     *
     * @param array<string,string|list<string>>|null $headers
     *
     * @throws WebhookException
     */
    public function unwrap(
        string $body,
        ?array $headers = null,
        ?string $secret = null
    ): CallAIGatherEndedWebhookEvent|CallAIGatherMessageHistoryUpdatedWebhookEvent|CallAIGatherPartialResultsWebhookEvent|ArtifactCompletedWebhookEvent|ArtifactFailedWebhookEvent|CallAnalyzedWebhookEvent|CallAnsweredWebhookEvent|CallBridgedWebhookEvent|CallConversationCreatedWebhookEvent|CallConversationEndedWebhookEvent|CallConversationInsightsGeneratedWebhookEvent|CallConversationMessagesAddedWebhookEvent|CallConversationStartFailedWebhookEvent|CallCostWebhookEvent|CallDeepfakeDetectionErrorWebhookEvent|CallDeepfakeDetectionResultWebhookEvent|CallDtmfReceivedWebhookEvent|CallEnqueuedWebhookEvent|CallForkStartedWebhookEvent|CallForkStoppedWebhookEvent|CallGatherEndedWebhookEvent|CallHangupWebhookEvent|CallHoldWebhookEvent|CallInitiatedWebhookEvent|CallLeftQueueWebhookEvent|CallMachineDetectionEndedWebhookEvent|CallMachineGreetingEndedWebhookEvent|CallMachinePremiumCallScreeningDetectedWebhookEvent|CallMachinePremiumDetectionEndedWebhookEvent|CallMachinePremiumDetectionStartedWebhookEvent|CallMachinePremiumGreetingEndedWebhookEvent|CallPaymentCompletedWebhookEvent|CallPaymentProgressWebhookEvent|CallPlaybackEndedWebhookEvent|CallPlaybackStartedWebhookEvent|CallRecordingErrorWebhookEvent|CallRecordingSavedWebhookEvent|CallRecordingTranscriptionSavedWebhookEvent|CallReferCompletedWebhookEvent|CallReferFailedWebhookEvent|CallReferStartedWebhookEvent|CallSiprecFailedWebhookEvent|CallSiprecStartedWebhookEvent|CallSiprecStoppedWebhookEvent|CallSpeakEndedWebhookEvent|CallSpeakStartedWebhookEvent|CallStreamingFailedWebhookEvent|CallStreamingStartedWebhookEvent|CallStreamingStoppedWebhookEvent|CallUnholdWebhookEvent|CampaignStatusUpdate|ConferenceCreatedWebhookEvent|ConferenceEndedWebhookEvent|ConferenceFloorChanged|ConferenceParticipantJoinedWebhookEvent|ConferenceParticipantLeftWebhookEvent|ConferenceParticipantPlaybackEndedWebhookEvent|ConferenceParticipantPlaybackStartedWebhookEvent|ConferenceParticipantSpeakEndedWebhookEvent|ConferenceParticipantSpeakStartedWebhookEvent|ConferencePlaybackEndedWebhookEvent|ConferencePlaybackStartedWebhookEvent|ConferenceRecordingSavedWebhookEvent|ConferenceSpeakEndedWebhookEvent|ConferenceSpeakStartedWebhookEvent|DeliveryUpdateWebhookEvent|FaxDelivered|FaxFailed|FaxMediaProcessed|FaxQueued|FaxSendingStarted|HostedNumberOrderEventWebhookEvent|InboundMessageWebhookEvent|NumberOrderStatusUpdate|NumberReputationExternalVerificationStatusChangedWebhookEvent|NumberReputationNumberFlaggedWebhookEvent|NumberReputationNumberRemovedWebhookEvent|RecordingDeletedWebhookEvent|RecordingDeletionFailedWebhookEvent|RecordingExportFailedWebhookEvent|RecordingExportedWebhookEvent|ReplacedLinkClickWebhookEvent|SessionStatusChangedWebhookEvent|TranscriptCompletedWebhookEvent|TranscriptDeletedWebhookEvent|TranscriptionWebhookEvent|WhatsappAccountUpdate|WhatsappMessageEcho|WhatsappWabaAddedWebhookEvent {
        try {
            $this->doVerifySignature($body, $headers ?? [], $secret);
        } catch (WebhookVerificationException $e) {
            throw new WebhookException('Could not verify webhook event signature', previous: $e);
        }

        try {
            $decoded = Util::decodeJson($body);

            // @phpstan-ignore return.type
            return Conversion::coerce(UnwrapWebhookEvent::class, value: $decoded);
        } catch (\Throwable $e) {
            throw new WebhookException('Error parsing webhook body', previous: $e);
        }
    }
}
