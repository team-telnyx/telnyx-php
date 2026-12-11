<?php

declare(strict_types=1);

namespace Telnyx\Webhooks;

use Telnyx\Core\Concerns\SdkUnion;
use Telnyx\Core\Conversion\Contracts\Converter;
use Telnyx\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type CallAIGatherEndedWebhookEventShape from \Telnyx\Webhooks\CallAIGatherEndedWebhookEvent
 * @phpstan-import-type CallAIGatherMessageHistoryUpdatedWebhookEventShape from \Telnyx\Webhooks\CallAIGatherMessageHistoryUpdatedWebhookEvent
 * @phpstan-import-type CallAIGatherPartialResultsWebhookEventShape from \Telnyx\Webhooks\CallAIGatherPartialResultsWebhookEvent
 * @phpstan-import-type ArtifactCompletedWebhookEventShape from \Telnyx\Webhooks\ArtifactCompletedWebhookEvent
 * @phpstan-import-type ArtifactFailedWebhookEventShape from \Telnyx\Webhooks\ArtifactFailedWebhookEvent
 * @phpstan-import-type CallAnalyzedWebhookEventShape from \Telnyx\Webhooks\CallAnalyzedWebhookEvent
 * @phpstan-import-type CallAnsweredWebhookEventShape from \Telnyx\Webhooks\CallAnsweredWebhookEvent
 * @phpstan-import-type CallBridgedWebhookEventShape from \Telnyx\Webhooks\CallBridgedWebhookEvent
 * @phpstan-import-type CallConversationCreatedWebhookEventShape from \Telnyx\Webhooks\CallConversationCreatedWebhookEvent
 * @phpstan-import-type CallConversationEndedWebhookEventShape from \Telnyx\Webhooks\CallConversationEndedWebhookEvent
 * @phpstan-import-type CallConversationInsightsGeneratedWebhookEventShape from \Telnyx\Webhooks\CallConversationInsightsGeneratedWebhookEvent
 * @phpstan-import-type CallConversationMessagesAddedWebhookEventShape from \Telnyx\Webhooks\CallConversationMessagesAddedWebhookEvent
 * @phpstan-import-type CallConversationStartFailedWebhookEventShape from \Telnyx\Webhooks\CallConversationStartFailedWebhookEvent
 * @phpstan-import-type CallCostWebhookEventShape from \Telnyx\Webhooks\CallCostWebhookEvent
 * @phpstan-import-type CallDeepfakeDetectionErrorWebhookEventShape from \Telnyx\Webhooks\CallDeepfakeDetectionErrorWebhookEvent
 * @phpstan-import-type CallDeepfakeDetectionResultWebhookEventShape from \Telnyx\Webhooks\CallDeepfakeDetectionResultWebhookEvent
 * @phpstan-import-type CallDtmfReceivedWebhookEventShape from \Telnyx\Webhooks\CallDtmfReceivedWebhookEvent
 * @phpstan-import-type CallEnqueuedWebhookEventShape from \Telnyx\Webhooks\CallEnqueuedWebhookEvent
 * @phpstan-import-type CallForkStartedWebhookEventShape from \Telnyx\Webhooks\CallForkStartedWebhookEvent
 * @phpstan-import-type CallForkStoppedWebhookEventShape from \Telnyx\Webhooks\CallForkStoppedWebhookEvent
 * @phpstan-import-type CallGatherEndedWebhookEventShape from \Telnyx\Webhooks\CallGatherEndedWebhookEvent
 * @phpstan-import-type CallHangupWebhookEventShape from \Telnyx\Webhooks\CallHangupWebhookEvent
 * @phpstan-import-type CallHoldWebhookEventShape from \Telnyx\Webhooks\CallHoldWebhookEvent
 * @phpstan-import-type CallInitiatedWebhookEventShape from \Telnyx\Webhooks\CallInitiatedWebhookEvent
 * @phpstan-import-type CallLeftQueueWebhookEventShape from \Telnyx\Webhooks\CallLeftQueueWebhookEvent
 * @phpstan-import-type CallMachineDetectionEndedWebhookEventShape from \Telnyx\Webhooks\CallMachineDetectionEndedWebhookEvent
 * @phpstan-import-type CallMachineGreetingEndedWebhookEventShape from \Telnyx\Webhooks\CallMachineGreetingEndedWebhookEvent
 * @phpstan-import-type CallMachinePremiumCallScreeningDetectedWebhookEventShape from \Telnyx\Webhooks\CallMachinePremiumCallScreeningDetectedWebhookEvent
 * @phpstan-import-type CallMachinePremiumDetectionEndedWebhookEventShape from \Telnyx\Webhooks\CallMachinePremiumDetectionEndedWebhookEvent
 * @phpstan-import-type CallMachinePremiumDetectionStartedWebhookEventShape from \Telnyx\Webhooks\CallMachinePremiumDetectionStartedWebhookEvent
 * @phpstan-import-type CallMachinePremiumGreetingEndedWebhookEventShape from \Telnyx\Webhooks\CallMachinePremiumGreetingEndedWebhookEvent
 * @phpstan-import-type CallPaymentCompletedWebhookEventShape from \Telnyx\Webhooks\CallPaymentCompletedWebhookEvent
 * @phpstan-import-type CallPaymentProgressWebhookEventShape from \Telnyx\Webhooks\CallPaymentProgressWebhookEvent
 * @phpstan-import-type CallPlaybackEndedWebhookEventShape from \Telnyx\Webhooks\CallPlaybackEndedWebhookEvent
 * @phpstan-import-type CallPlaybackStartedWebhookEventShape from \Telnyx\Webhooks\CallPlaybackStartedWebhookEvent
 * @phpstan-import-type CallRecordingErrorWebhookEventShape from \Telnyx\Webhooks\CallRecordingErrorWebhookEvent
 * @phpstan-import-type CallRecordingSavedWebhookEventShape from \Telnyx\Webhooks\CallRecordingSavedWebhookEvent
 * @phpstan-import-type CallRecordingTranscriptionSavedWebhookEventShape from \Telnyx\Webhooks\CallRecordingTranscriptionSavedWebhookEvent
 * @phpstan-import-type CallReferCompletedWebhookEventShape from \Telnyx\Webhooks\CallReferCompletedWebhookEvent
 * @phpstan-import-type CallReferFailedWebhookEventShape from \Telnyx\Webhooks\CallReferFailedWebhookEvent
 * @phpstan-import-type CallReferStartedWebhookEventShape from \Telnyx\Webhooks\CallReferStartedWebhookEvent
 * @phpstan-import-type CallSiprecFailedWebhookEventShape from \Telnyx\Webhooks\CallSiprecFailedWebhookEvent
 * @phpstan-import-type CallSiprecStartedWebhookEventShape from \Telnyx\Webhooks\CallSiprecStartedWebhookEvent
 * @phpstan-import-type CallSiprecStoppedWebhookEventShape from \Telnyx\Webhooks\CallSiprecStoppedWebhookEvent
 * @phpstan-import-type CallSpeakEndedWebhookEventShape from \Telnyx\Webhooks\CallSpeakEndedWebhookEvent
 * @phpstan-import-type CallSpeakStartedWebhookEventShape from \Telnyx\Webhooks\CallSpeakStartedWebhookEvent
 * @phpstan-import-type CallStreamingFailedWebhookEventShape from \Telnyx\Webhooks\CallStreamingFailedWebhookEvent
 * @phpstan-import-type CallStreamingStartedWebhookEventShape from \Telnyx\Webhooks\CallStreamingStartedWebhookEvent
 * @phpstan-import-type CallStreamingStoppedWebhookEventShape from \Telnyx\Webhooks\CallStreamingStoppedWebhookEvent
 * @phpstan-import-type CallUnholdWebhookEventShape from \Telnyx\Webhooks\CallUnholdWebhookEvent
 * @phpstan-import-type CampaignStatusUpdateShape from \Telnyx\Webhooks\CampaignStatusUpdate
 * @phpstan-import-type ConferenceCreatedWebhookEventShape from \Telnyx\Webhooks\ConferenceCreatedWebhookEvent
 * @phpstan-import-type ConferenceEndedWebhookEventShape from \Telnyx\Webhooks\ConferenceEndedWebhookEvent
 * @phpstan-import-type ConferenceFloorChangedShape from \Telnyx\Webhooks\ConferenceFloorChanged
 * @phpstan-import-type ConferenceParticipantJoinedWebhookEventShape from \Telnyx\Webhooks\ConferenceParticipantJoinedWebhookEvent
 * @phpstan-import-type ConferenceParticipantLeftWebhookEventShape from \Telnyx\Webhooks\ConferenceParticipantLeftWebhookEvent
 * @phpstan-import-type ConferenceParticipantPlaybackEndedWebhookEventShape from \Telnyx\Webhooks\ConferenceParticipantPlaybackEndedWebhookEvent
 * @phpstan-import-type ConferenceParticipantPlaybackStartedWebhookEventShape from \Telnyx\Webhooks\ConferenceParticipantPlaybackStartedWebhookEvent
 * @phpstan-import-type ConferenceParticipantSpeakEndedWebhookEventShape from \Telnyx\Webhooks\ConferenceParticipantSpeakEndedWebhookEvent
 * @phpstan-import-type ConferenceParticipantSpeakStartedWebhookEventShape from \Telnyx\Webhooks\ConferenceParticipantSpeakStartedWebhookEvent
 * @phpstan-import-type ConferencePlaybackEndedWebhookEventShape from \Telnyx\Webhooks\ConferencePlaybackEndedWebhookEvent
 * @phpstan-import-type ConferencePlaybackStartedWebhookEventShape from \Telnyx\Webhooks\ConferencePlaybackStartedWebhookEvent
 * @phpstan-import-type ConferenceRecordingSavedWebhookEventShape from \Telnyx\Webhooks\ConferenceRecordingSavedWebhookEvent
 * @phpstan-import-type ConferenceSpeakEndedWebhookEventShape from \Telnyx\Webhooks\ConferenceSpeakEndedWebhookEvent
 * @phpstan-import-type ConferenceSpeakStartedWebhookEventShape from \Telnyx\Webhooks\ConferenceSpeakStartedWebhookEvent
 * @phpstan-import-type DeliveryUpdateWebhookEventShape from \Telnyx\Webhooks\DeliveryUpdateWebhookEvent
 * @phpstan-import-type FaxDeliveredShape from \Telnyx\Webhooks\FaxDelivered
 * @phpstan-import-type FaxFailedShape from \Telnyx\Webhooks\FaxFailed
 * @phpstan-import-type FaxMediaProcessedShape from \Telnyx\Webhooks\FaxMediaProcessed
 * @phpstan-import-type FaxQueuedShape from \Telnyx\Webhooks\FaxQueued
 * @phpstan-import-type FaxSendingStartedShape from \Telnyx\Webhooks\FaxSendingStarted
 * @phpstan-import-type HostedNumberOrderEventWebhookEventShape from \Telnyx\Webhooks\HostedNumberOrderEventWebhookEvent
 * @phpstan-import-type InboundMessageWebhookEventShape from \Telnyx\Webhooks\InboundMessageWebhookEvent
 * @phpstan-import-type NumberOrderStatusUpdateShape from \Telnyx\Webhooks\NumberOrderStatusUpdate
 * @phpstan-import-type NumberReputationExternalVerificationStatusChangedWebhookEventShape from \Telnyx\Webhooks\NumberReputationExternalVerificationStatusChangedWebhookEvent
 * @phpstan-import-type NumberReputationNumberFlaggedWebhookEventShape from \Telnyx\Webhooks\NumberReputationNumberFlaggedWebhookEvent
 * @phpstan-import-type NumberReputationNumberRemovedWebhookEventShape from \Telnyx\Webhooks\NumberReputationNumberRemovedWebhookEvent
 * @phpstan-import-type RecordingDeletedWebhookEventShape from \Telnyx\Webhooks\RecordingDeletedWebhookEvent
 * @phpstan-import-type RecordingDeletionFailedWebhookEventShape from \Telnyx\Webhooks\RecordingDeletionFailedWebhookEvent
 * @phpstan-import-type RecordingExportFailedWebhookEventShape from \Telnyx\Webhooks\RecordingExportFailedWebhookEvent
 * @phpstan-import-type RecordingExportedWebhookEventShape from \Telnyx\Webhooks\RecordingExportedWebhookEvent
 * @phpstan-import-type ReplacedLinkClickWebhookEventShape from \Telnyx\Webhooks\ReplacedLinkClickWebhookEvent
 * @phpstan-import-type SessionStatusChangedWebhookEventShape from \Telnyx\Webhooks\SessionStatusChangedWebhookEvent
 * @phpstan-import-type TranscriptCompletedWebhookEventShape from \Telnyx\Webhooks\TranscriptCompletedWebhookEvent
 * @phpstan-import-type TranscriptDeletedWebhookEventShape from \Telnyx\Webhooks\TranscriptDeletedWebhookEvent
 * @phpstan-import-type TranscriptionWebhookEventShape from \Telnyx\Webhooks\TranscriptionWebhookEvent
 * @phpstan-import-type WhatsappAccountUpdateShape from \Telnyx\Webhooks\WhatsappAccountUpdate
 * @phpstan-import-type WhatsappMessageEchoShape from \Telnyx\Webhooks\WhatsappMessageEcho
 * @phpstan-import-type WhatsappWabaAddedWebhookEventShape from \Telnyx\Webhooks\WhatsappWabaAddedWebhookEvent
 *
 * @phpstan-type UnsafeUnwrapWebhookEventVariants = CallAIGatherEndedWebhookEvent|CallAIGatherMessageHistoryUpdatedWebhookEvent|CallAIGatherPartialResultsWebhookEvent|ArtifactCompletedWebhookEvent|ArtifactFailedWebhookEvent|CallAnalyzedWebhookEvent|CallAnsweredWebhookEvent|CallBridgedWebhookEvent|CallConversationCreatedWebhookEvent|CallConversationEndedWebhookEvent|CallConversationInsightsGeneratedWebhookEvent|CallConversationMessagesAddedWebhookEvent|CallConversationStartFailedWebhookEvent|CallCostWebhookEvent|CallDeepfakeDetectionErrorWebhookEvent|CallDeepfakeDetectionResultWebhookEvent|CallDtmfReceivedWebhookEvent|CallEnqueuedWebhookEvent|CallForkStartedWebhookEvent|CallForkStoppedWebhookEvent|CallGatherEndedWebhookEvent|CallHangupWebhookEvent|CallHoldWebhookEvent|CallInitiatedWebhookEvent|CallLeftQueueWebhookEvent|CallMachineDetectionEndedWebhookEvent|CallMachineGreetingEndedWebhookEvent|CallMachinePremiumCallScreeningDetectedWebhookEvent|CallMachinePremiumDetectionEndedWebhookEvent|CallMachinePremiumDetectionStartedWebhookEvent|CallMachinePremiumGreetingEndedWebhookEvent|CallPaymentCompletedWebhookEvent|CallPaymentProgressWebhookEvent|CallPlaybackEndedWebhookEvent|CallPlaybackStartedWebhookEvent|CallRecordingErrorWebhookEvent|CallRecordingSavedWebhookEvent|CallRecordingTranscriptionSavedWebhookEvent|CallReferCompletedWebhookEvent|CallReferFailedWebhookEvent|CallReferStartedWebhookEvent|CallSiprecFailedWebhookEvent|CallSiprecStartedWebhookEvent|CallSiprecStoppedWebhookEvent|CallSpeakEndedWebhookEvent|CallSpeakStartedWebhookEvent|CallStreamingFailedWebhookEvent|CallStreamingStartedWebhookEvent|CallStreamingStoppedWebhookEvent|CallUnholdWebhookEvent|CampaignStatusUpdate|ConferenceCreatedWebhookEvent|ConferenceEndedWebhookEvent|ConferenceFloorChanged|ConferenceParticipantJoinedWebhookEvent|ConferenceParticipantLeftWebhookEvent|ConferenceParticipantPlaybackEndedWebhookEvent|ConferenceParticipantPlaybackStartedWebhookEvent|ConferenceParticipantSpeakEndedWebhookEvent|ConferenceParticipantSpeakStartedWebhookEvent|ConferencePlaybackEndedWebhookEvent|ConferencePlaybackStartedWebhookEvent|ConferenceRecordingSavedWebhookEvent|ConferenceSpeakEndedWebhookEvent|ConferenceSpeakStartedWebhookEvent|DeliveryUpdateWebhookEvent|FaxDelivered|FaxFailed|FaxMediaProcessed|FaxQueued|FaxSendingStarted|HostedNumberOrderEventWebhookEvent|InboundMessageWebhookEvent|NumberOrderStatusUpdate|NumberReputationExternalVerificationStatusChangedWebhookEvent|NumberReputationNumberFlaggedWebhookEvent|NumberReputationNumberRemovedWebhookEvent|RecordingDeletedWebhookEvent|RecordingDeletionFailedWebhookEvent|RecordingExportFailedWebhookEvent|RecordingExportedWebhookEvent|ReplacedLinkClickWebhookEvent|SessionStatusChangedWebhookEvent|TranscriptCompletedWebhookEvent|TranscriptDeletedWebhookEvent|TranscriptionWebhookEvent|WhatsappAccountUpdate|WhatsappMessageEcho|WhatsappWabaAddedWebhookEvent
 * @phpstan-type UnsafeUnwrapWebhookEventShape = UnsafeUnwrapWebhookEventVariants|CallAIGatherEndedWebhookEventShape|CallAIGatherMessageHistoryUpdatedWebhookEventShape|CallAIGatherPartialResultsWebhookEventShape|ArtifactCompletedWebhookEventShape|ArtifactFailedWebhookEventShape|CallAnalyzedWebhookEventShape|CallAnsweredWebhookEventShape|CallBridgedWebhookEventShape|CallConversationCreatedWebhookEventShape|CallConversationEndedWebhookEventShape|CallConversationInsightsGeneratedWebhookEventShape|CallConversationMessagesAddedWebhookEventShape|CallConversationStartFailedWebhookEventShape|CallCostWebhookEventShape|CallDeepfakeDetectionErrorWebhookEventShape|CallDeepfakeDetectionResultWebhookEventShape|CallDtmfReceivedWebhookEventShape|CallEnqueuedWebhookEventShape|CallForkStartedWebhookEventShape|CallForkStoppedWebhookEventShape|CallGatherEndedWebhookEventShape|CallHangupWebhookEventShape|CallHoldWebhookEventShape|CallInitiatedWebhookEventShape|CallLeftQueueWebhookEventShape|CallMachineDetectionEndedWebhookEventShape|CallMachineGreetingEndedWebhookEventShape|CallMachinePremiumCallScreeningDetectedWebhookEventShape|CallMachinePremiumDetectionEndedWebhookEventShape|CallMachinePremiumDetectionStartedWebhookEventShape|CallMachinePremiumGreetingEndedWebhookEventShape|CallPaymentCompletedWebhookEventShape|CallPaymentProgressWebhookEventShape|CallPlaybackEndedWebhookEventShape|CallPlaybackStartedWebhookEventShape|CallRecordingErrorWebhookEventShape|CallRecordingSavedWebhookEventShape|CallRecordingTranscriptionSavedWebhookEventShape|CallReferCompletedWebhookEventShape|CallReferFailedWebhookEventShape|CallReferStartedWebhookEventShape|CallSiprecFailedWebhookEventShape|CallSiprecStartedWebhookEventShape|CallSiprecStoppedWebhookEventShape|CallSpeakEndedWebhookEventShape|CallSpeakStartedWebhookEventShape|CallStreamingFailedWebhookEventShape|CallStreamingStartedWebhookEventShape|CallStreamingStoppedWebhookEventShape|CallUnholdWebhookEventShape|CampaignStatusUpdateShape|ConferenceCreatedWebhookEventShape|ConferenceEndedWebhookEventShape|ConferenceFloorChangedShape|ConferenceParticipantJoinedWebhookEventShape|ConferenceParticipantLeftWebhookEventShape|ConferenceParticipantPlaybackEndedWebhookEventShape|ConferenceParticipantPlaybackStartedWebhookEventShape|ConferenceParticipantSpeakEndedWebhookEventShape|ConferenceParticipantSpeakStartedWebhookEventShape|ConferencePlaybackEndedWebhookEventShape|ConferencePlaybackStartedWebhookEventShape|ConferenceRecordingSavedWebhookEventShape|ConferenceSpeakEndedWebhookEventShape|ConferenceSpeakStartedWebhookEventShape|DeliveryUpdateWebhookEventShape|FaxDeliveredShape|FaxFailedShape|FaxMediaProcessedShape|FaxQueuedShape|FaxSendingStartedShape|HostedNumberOrderEventWebhookEventShape|InboundMessageWebhookEventShape|NumberOrderStatusUpdateShape|NumberReputationExternalVerificationStatusChangedWebhookEventShape|NumberReputationNumberFlaggedWebhookEventShape|NumberReputationNumberRemovedWebhookEventShape|RecordingDeletedWebhookEventShape|RecordingDeletionFailedWebhookEventShape|RecordingExportFailedWebhookEventShape|RecordingExportedWebhookEventShape|ReplacedLinkClickWebhookEventShape|SessionStatusChangedWebhookEventShape|TranscriptCompletedWebhookEventShape|TranscriptDeletedWebhookEventShape|TranscriptionWebhookEventShape|WhatsappAccountUpdateShape|WhatsappMessageEchoShape|WhatsappWabaAddedWebhookEventShape
 */
final class UnsafeUnwrapWebhookEvent implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            CallAIGatherEndedWebhookEvent::class,
            CallAIGatherMessageHistoryUpdatedWebhookEvent::class,
            CallAIGatherPartialResultsWebhookEvent::class,
            ArtifactCompletedWebhookEvent::class,
            ArtifactFailedWebhookEvent::class,
            CallAnalyzedWebhookEvent::class,
            CallAnsweredWebhookEvent::class,
            CallBridgedWebhookEvent::class,
            CallConversationCreatedWebhookEvent::class,
            CallConversationEndedWebhookEvent::class,
            CallConversationInsightsGeneratedWebhookEvent::class,
            CallConversationMessagesAddedWebhookEvent::class,
            CallConversationStartFailedWebhookEvent::class,
            CallCostWebhookEvent::class,
            CallDeepfakeDetectionErrorWebhookEvent::class,
            CallDeepfakeDetectionResultWebhookEvent::class,
            CallDtmfReceivedWebhookEvent::class,
            CallEnqueuedWebhookEvent::class,
            CallForkStartedWebhookEvent::class,
            CallForkStoppedWebhookEvent::class,
            CallGatherEndedWebhookEvent::class,
            CallHangupWebhookEvent::class,
            CallHoldWebhookEvent::class,
            CallInitiatedWebhookEvent::class,
            CallLeftQueueWebhookEvent::class,
            CallMachineDetectionEndedWebhookEvent::class,
            CallMachineGreetingEndedWebhookEvent::class,
            CallMachinePremiumCallScreeningDetectedWebhookEvent::class,
            CallMachinePremiumDetectionEndedWebhookEvent::class,
            CallMachinePremiumDetectionStartedWebhookEvent::class,
            CallMachinePremiumGreetingEndedWebhookEvent::class,
            CallPaymentCompletedWebhookEvent::class,
            CallPaymentProgressWebhookEvent::class,
            CallPlaybackEndedWebhookEvent::class,
            CallPlaybackStartedWebhookEvent::class,
            CallRecordingErrorWebhookEvent::class,
            CallRecordingSavedWebhookEvent::class,
            CallRecordingTranscriptionSavedWebhookEvent::class,
            CallReferCompletedWebhookEvent::class,
            CallReferFailedWebhookEvent::class,
            CallReferStartedWebhookEvent::class,
            CallSiprecFailedWebhookEvent::class,
            CallSiprecStartedWebhookEvent::class,
            CallSiprecStoppedWebhookEvent::class,
            CallSpeakEndedWebhookEvent::class,
            CallSpeakStartedWebhookEvent::class,
            CallStreamingFailedWebhookEvent::class,
            CallStreamingStartedWebhookEvent::class,
            CallStreamingStoppedWebhookEvent::class,
            CallUnholdWebhookEvent::class,
            CampaignStatusUpdate::class,
            ConferenceCreatedWebhookEvent::class,
            ConferenceEndedWebhookEvent::class,
            ConferenceFloorChanged::class,
            ConferenceParticipantJoinedWebhookEvent::class,
            ConferenceParticipantLeftWebhookEvent::class,
            ConferenceParticipantPlaybackEndedWebhookEvent::class,
            ConferenceParticipantPlaybackStartedWebhookEvent::class,
            ConferenceParticipantSpeakEndedWebhookEvent::class,
            ConferenceParticipantSpeakStartedWebhookEvent::class,
            ConferencePlaybackEndedWebhookEvent::class,
            ConferencePlaybackStartedWebhookEvent::class,
            ConferenceRecordingSavedWebhookEvent::class,
            ConferenceSpeakEndedWebhookEvent::class,
            ConferenceSpeakStartedWebhookEvent::class,
            DeliveryUpdateWebhookEvent::class,
            FaxDelivered::class,
            FaxFailed::class,
            FaxMediaProcessed::class,
            FaxQueued::class,
            FaxSendingStarted::class,
            HostedNumberOrderEventWebhookEvent::class,
            InboundMessageWebhookEvent::class,
            NumberOrderStatusUpdate::class,
            NumberReputationExternalVerificationStatusChangedWebhookEvent::class,
            NumberReputationNumberFlaggedWebhookEvent::class,
            NumberReputationNumberRemovedWebhookEvent::class,
            RecordingDeletedWebhookEvent::class,
            RecordingDeletionFailedWebhookEvent::class,
            RecordingExportFailedWebhookEvent::class,
            RecordingExportedWebhookEvent::class,
            ReplacedLinkClickWebhookEvent::class,
            SessionStatusChangedWebhookEvent::class,
            TranscriptCompletedWebhookEvent::class,
            TranscriptDeletedWebhookEvent::class,
            TranscriptionWebhookEvent::class,
            WhatsappAccountUpdate::class,
            WhatsappMessageEcho::class,
            WhatsappWabaAddedWebhookEvent::class,
        ];
    }
}
