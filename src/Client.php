<?php

declare(strict_types=1);

namespace Telnyx;

use Http\Discovery\Psr17FactoryDiscovery;
use Telnyx\Core\BaseClient;
use Telnyx\Core\Implementation\GuzzleHttpClient;
use Telnyx\Core\Implementation\StreamingHttpClient;
use Telnyx\Core\Util;
use Telnyx\Services\AccessIPAddressService;
use Telnyx\Services\AccessIPRangesService;
use Telnyx\Services\ActionsService;
use Telnyx\Services\AddressesService;
use Telnyx\Services\AdvancedOrdersService;
use Telnyx\Services\AgentGatewaysService;
use Telnyx\Services\AgentReposService;
use Telnyx\Services\AIService;
use Telnyx\Services\AlphanumericSenderIDsService;
use Telnyx\Services\ArtifactDownloadsService;
use Telnyx\Services\AudioWatermarkDetectionsService;
use Telnyx\Services\AuditEventsService;
use Telnyx\Services\AuthenticationProvidersService;
use Telnyx\Services\AvailablePhoneNumberBlocksService;
use Telnyx\Services\AvailablePhoneNumbersService;
use Telnyx\Services\BalanceService;
use Telnyx\Services\BillingGroupsService;
use Telnyx\Services\BotChallengeService;
use Telnyx\Services\BotSessionsService;
use Telnyx\Services\BotSignupService;
use Telnyx\Services\BrowserSessionsService;
use Telnyx\Services\BulkSimCardActionsService;
use Telnyx\Services\BundlePricingService;
use Telnyx\Services\CalendarConnectionsService;
use Telnyx\Services\CallControlApplicationsService;
use Telnyx\Services\CallEventsService;
use Telnyx\Services\CallReasonsService;
use Telnyx\Services\CallsService;
use Telnyx\Services\ChannelZonesService;
use Telnyx\Services\ChargesBreakdownService;
use Telnyx\Services\ChargesSummaryService;
use Telnyx\Services\CommentsService;
use Telnyx\Services\ComputeService;
use Telnyx\Services\ConferencesService;
use Telnyx\Services\ConnectionsService;
use Telnyx\Services\CountryCoverageService;
use Telnyx\Services\CredentialConnectionsService;
use Telnyx\Services\CustomerServiceRecordsService;
use Telnyx\Services\CustomStorageCredentialsService;
use Telnyx\Services\DetailRecordsService;
use Telnyx\Services\DialMetricsService;
use Telnyx\Services\DialogflowConnectionsService;
use Telnyx\Services\DirService;
use Telnyx\Services\DNSServersService;
use Telnyx\Services\DocumentLinksService;
use Telnyx\Services\DocumentsService;
use Telnyx\Services\DynamicEmergencyAddressesService;
use Telnyx\Services\DynamicEmergencyEndpointsService;
use Telnyx\Services\EmailBlocksService;
use Telnyx\Services\EmailDomainsService;
use Telnyx\Services\EmailEventsService;
use Telnyx\Services\EmailInboxesService;
use Telnyx\Services\EmailMessagesService;
use Telnyx\Services\EmailService;
use Telnyx\Services\EmailTemplatesService;
use Telnyx\Services\EmailThreadsService;
use Telnyx\Services\EmailUnsubscribeGroupsService;
use Telnyx\Services\EmailValidationsService;
use Telnyx\Services\EnterprisesService;
use Telnyx\Services\ExternalConnectionsService;
use Telnyx\Services\ExternalRequirementsService;
use Telnyx\Services\FaxApplicationsService;
use Telnyx\Services\FaxesService;
use Telnyx\Services\FqdnConnectionsService;
use Telnyx\Services\FqdnsService;
use Telnyx\Services\GlobalIPAllowedPortsService;
use Telnyx\Services\GlobalIPAssignmentsService;
use Telnyx\Services\GlobalIPAssignmentsUsageService;
use Telnyx\Services\GlobalIPHealthChecksService;
use Telnyx\Services\GlobalIPHealthCheckTypesService;
use Telnyx\Services\GlobalIPLatencyService;
use Telnyx\Services\GlobalIPProtocolsService;
use Telnyx\Services\GlobalIPsService;
use Telnyx\Services\IamService;
use Telnyx\Services\InboundChannelsService;
use Telnyx\Services\InexplicitNumberOrdersService;
use Telnyx\Services\InfringementClaimsService;
use Telnyx\Services\IntegrationSecretsService;
use Telnyx\Services\InventoryCoverageService;
use Telnyx\Services\InvoicesService;
use Telnyx\Services\IPConnectionsService;
use Telnyx\Services\IPsService;
use Telnyx\Services\LedgerBillingGroupReportsService;
use Telnyx\Services\LegacyService;
use Telnyx\Services\ListService;
use Telnyx\Services\LlmTokenGatewayService;
use Telnyx\Services\MachinePaymentsService;
use Telnyx\Services\ManagedAccountsService;
use Telnyx\Services\MediaService;
use Telnyx\Services\MeetingBotLoginGroupsService;
use Telnyx\Services\MeetingBotService;
use Telnyx\Services\MeetingSessionsService;
use Telnyx\Services\MessagesService;
use Telnyx\Services\Messaging10dlcService;
use Telnyx\Services\MessagingHostedNumberOrdersService;
use Telnyx\Services\MessagingHostedNumbersService;
use Telnyx\Services\MessagingNumbersBulkUpdatesService;
use Telnyx\Services\MessagingOptoutsService;
use Telnyx\Services\MessagingProfileMetricsService;
use Telnyx\Services\MessagingProfilesService;
use Telnyx\Services\MessagingService;
use Telnyx\Services\MessagingTollfreeService;
use Telnyx\Services\MessagingURLDomainsService;
use Telnyx\Services\MobileNetworkOperatorsService;
use Telnyx\Services\MobilePhoneNumbersService;
use Telnyx\Services\MobilePushCredentialsService;
use Telnyx\Services\MobileVoiceConnectionsService;
use Telnyx\Services\NetworkCoverageService;
use Telnyx\Services\NetworkRoutesService;
use Telnyx\Services\NetworksService;
use Telnyx\Services\NoiseSuppressionEnginesService;
use Telnyx\Services\NotificationChannelsService;
use Telnyx\Services\NotificationEventConditionsService;
use Telnyx\Services\NotificationEventsService;
use Telnyx\Services\NotificationProfilesService;
use Telnyx\Services\NotificationSettingsService;
use Telnyx\Services\NumberBlockOrdersService;
use Telnyx\Services\NumberLookupService;
use Telnyx\Services\NumberOrderPhoneNumbersService;
use Telnyx\Services\NumberOrdersService;
use Telnyx\Services\NumberReservationsService;
use Telnyx\Services\NumbersFeaturesService;
use Telnyx\Services\OAuthClientsService;
use Telnyx\Services\OAuthGrantsService;
use Telnyx\Services\OAuthService;
use Telnyx\Services\OperatorConnectService;
use Telnyx\Services\OrganizationsService;
use Telnyx\Services\OtaUpdatesService;
use Telnyx\Services\OutboundVoiceProfilesService;
use Telnyx\Services\PayConnectorsService;
use Telnyx\Services\PaymentService;
use Telnyx\Services\PhoneNumberBlocksService;
use Telnyx\Services\PhoneNumbersRegulatoryRequirementsService;
use Telnyx\Services\PhoneNumbersService;
use Telnyx\Services\PortabilityChecksService;
use Telnyx\Services\PortingOrdersService;
use Telnyx\Services\PortingPhoneNumbersService;
use Telnyx\Services\PortingService;
use Telnyx\Services\PortoutsService;
use Telnyx\Services\PricingService;
use Telnyx\Services\PrivateWirelessGatewaysService;
use Telnyx\Services\PronunciationDictsService;
use Telnyx\Services\PublicInternetGatewaysService;
use Telnyx\Services\QueuesService;
use Telnyx\Services\RcsService;
use Telnyx\Services\RecordingsService;
use Telnyx\Services\RecordingTranscriptionsService;
use Telnyx\Services\RegionsService;
use Telnyx\Services\RegulatoryRequirementsService;
use Telnyx\Services\ReportsService;
use Telnyx\Services\ReputationService;
use Telnyx\Services\RequirementGroupsService;
use Telnyx\Services\RequirementsService;
use Telnyx\Services\RequirementTypesService;
use Telnyx\Services\RoomCompositionsService;
use Telnyx\Services\RoomParticipantsService;
use Telnyx\Services\RoomRecordingsService;
use Telnyx\Services\RoomsService;
use Telnyx\Services\SessionAnalysisService;
use Telnyx\Services\SetiService;
use Telnyx\Services\ShortCodesService;
use Telnyx\Services\SimCardDataUsageNotificationsService;
use Telnyx\Services\SimCardGroupsService;
use Telnyx\Services\SimCardOrderPreviewService;
use Telnyx\Services\SimCardOrdersService;
use Telnyx\Services\SimCardsService;
use Telnyx\Services\SiprecConnectorsService;
use Telnyx\Services\SipRegistrationStatusService;
use Telnyx\Services\SpeechToTextService;
use Telnyx\Services\SpendLimitsService;
use Telnyx\Services\StorageService;
use Telnyx\Services\SttIntegrationsService;
use Telnyx\Services\SubNumberOrdersReportService;
use Telnyx\Services\SubNumberOrdersService;
use Telnyx\Services\TailscaleSubnetRoutersService;
use Telnyx\Services\TelephonyCredentialsService;
use Telnyx\Services\TermsOfServiceService;
use Telnyx\Services\TexmlApplicationsService;
use Telnyx\Services\TexmlService;
use Telnyx\Services\TextToSpeechService;
use Telnyx\Services\TrafficPolicyProfilesService;
use Telnyx\Services\TunnelsService;
use Telnyx\Services\UacConnectionsService;
use Telnyx\Services\UsageReportsService;
use Telnyx\Services\UserAddressesService;
use Telnyx\Services\UserProfileService;
use Telnyx\Services\UserTagsService;
use Telnyx\Services\VerificationsService;
use Telnyx\Services\VerifiedNumbersService;
use Telnyx\Services\VerifyProfilesService;
use Telnyx\Services\VirtualCrossConnectsCoverageService;
use Telnyx\Services\VirtualCrossConnectsService;
use Telnyx\Services\VoiceClonesService;
use Telnyx\Services\VoiceDesignsService;
use Telnyx\Services\VoiceSamplesService;
use Telnyx\Services\VoiceSDKCallReportsService;
use Telnyx\Services\WebhookDeliveriesService;
use Telnyx\Services\WebhooksService;
use Telnyx\Services\WebSearchService;
use Telnyx\Services\WellKnownService;
use Telnyx\Services\WhatsappMessageTemplatesService;
use Telnyx\Services\WhatsappService;
use Telnyx\Services\WireguardInterfacesService;
use Telnyx\Services\WireguardPeersService;
use Telnyx\Services\WirelessBlocklistsService;
use Telnyx\Services\WirelessBlocklistValuesService;
use Telnyx\Services\WirelessService;
use Telnyx\Services\X402Service;

/**
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 * @phpstan-import-type NormalizedRequest from \Telnyx\Core\BaseClient
 */
class Client extends BaseClient
{
    public string $apiKey;

    public string $clientID;

    public string $clientSecret;

    public string $publicKey;

    public bool $baseUrlOverridden;

    /**
     * @api
     */
    public BrowserSessionsService $browserSessions;

    /**
     * @api
     */
    public LegacyService $legacy;

    /**
     * @api
     */
    public OAuthService $oauth;

    /**
     * @api
     */
    public OAuthClientsService $oauthClients;

    /**
     * @api
     */
    public OAuthGrantsService $oauthGrants;

    /**
     * @api
     */
    public WebhooksService $webhooks;

    /**
     * @api
     */
    public AccessIPAddressService $accessIPAddress;

    /**
     * @api
     */
    public AccessIPRangesService $accessIPRanges;

    /**
     * @api
     */
    public ActionsService $actions;

    /**
     * @api
     */
    public AddressesService $addresses;

    /**
     * @api
     */
    public AdvancedOrdersService $advancedOrders;

    /**
     * @api
     */
    public AIService $ai;

    /**
     * @api
     */
    public AuditEventsService $auditEvents;

    /**
     * @api
     */
    public AuthenticationProvidersService $authenticationProviders;

    /**
     * @api
     */
    public AvailablePhoneNumberBlocksService $availablePhoneNumberBlocks;

    /**
     * @api
     */
    public AvailablePhoneNumbersService $availablePhoneNumbers;

    /**
     * @api
     */
    public BalanceService $balance;

    /**
     * @api
     */
    public BillingGroupsService $billingGroups;

    /**
     * @api
     */
    public BulkSimCardActionsService $bulkSimCardActions;

    /**
     * @api
     */
    public BundlePricingService $bundlePricing;

    /**
     * @api
     */
    public CallControlApplicationsService $callControlApplications;

    /**
     * @api
     */
    public CallEventsService $callEvents;

    /**
     * @api
     */
    public CallsService $calls;

    /**
     * @api
     */
    public ChannelZonesService $channelZones;

    /**
     * @api
     */
    public ChargesBreakdownService $chargesBreakdown;

    /**
     * @api
     */
    public ChargesSummaryService $chargesSummary;

    /**
     * @api
     */
    public CommentsService $comments;

    /**
     * @api
     */
    public ConferencesService $conferences;

    /**
     * @api
     */
    public ConnectionsService $connections;

    /**
     * @api
     */
    public CountryCoverageService $countryCoverage;

    /**
     * @api
     */
    public CredentialConnectionsService $credentialConnections;

    /**
     * @api
     */
    public CustomStorageCredentialsService $customStorageCredentials;

    /**
     * @api
     */
    public CustomerServiceRecordsService $customerServiceRecords;

    /**
     * @api
     */
    public DetailRecordsService $detailRecords;

    /**
     * @api
     */
    public DialogflowConnectionsService $dialogflowConnections;

    /**
     * @api
     */
    public DocumentLinksService $documentLinks;

    /**
     * @api
     */
    public DocumentsService $documents;

    /**
     * @api
     */
    public DynamicEmergencyAddressesService $dynamicEmergencyAddresses;

    /**
     * @api
     */
    public DynamicEmergencyEndpointsService $dynamicEmergencyEndpoints;

    /**
     * @api
     */
    public ExternalConnectionsService $externalConnections;

    /**
     * @api
     */
    public FaxApplicationsService $faxApplications;

    /**
     * @api
     */
    public FaxesService $faxes;

    /**
     * @api
     */
    public FqdnConnectionsService $fqdnConnections;

    /**
     * @api
     */
    public FqdnsService $fqdns;

    /**
     * @api
     */
    public GlobalIPAllowedPortsService $globalIPAllowedPorts;

    /**
     * @api
     */
    public GlobalIPAssignmentsService $globalIPAssignments;

    /**
     * @api
     */
    public GlobalIPAssignmentsUsageService $globalIPAssignmentsUsage;

    /**
     * @api
     */
    public GlobalIPHealthCheckTypesService $globalIPHealthCheckTypes;

    /**
     * @api
     */
    public GlobalIPHealthChecksService $globalIPHealthChecks;

    /**
     * @api
     */
    public GlobalIPLatencyService $globalIPLatency;

    /**
     * @api
     */
    public GlobalIPProtocolsService $globalIPProtocols;

    /**
     * @api
     */
    public GlobalIPsService $globalIPs;

    /**
     * @api
     */
    public InboundChannelsService $inboundChannels;

    /**
     * @api
     */
    public IntegrationSecretsService $integrationSecrets;

    /**
     * @api
     */
    public InventoryCoverageService $inventoryCoverage;

    /**
     * @api
     */
    public InvoicesService $invoices;

    /**
     * @api
     */
    public IPConnectionsService $ipConnections;

    /**
     * @api
     */
    public IPsService $ips;

    /**
     * @api
     */
    public LedgerBillingGroupReportsService $ledgerBillingGroupReports;

    /**
     * @api
     */
    public ListService $list;

    /**
     * @api
     */
    public ManagedAccountsService $managedAccounts;

    /**
     * @api
     */
    public MediaService $media;

    /**
     * @api
     */
    public MessagesService $messages;

    /**
     * @api
     */
    public MessagingService $messaging;

    /**
     * @api
     */
    public MessagingHostedNumberOrdersService $messagingHostedNumberOrders;

    /**
     * @api
     */
    public MessagingHostedNumbersService $messagingHostedNumbers;

    /**
     * @api
     */
    public MessagingNumbersBulkUpdatesService $messagingNumbersBulkUpdates;

    /**
     * @api
     */
    public MessagingOptoutsService $messagingOptouts;

    /**
     * @api
     */
    public MessagingProfilesService $messagingProfiles;

    /**
     * @api
     */
    public MessagingTollfreeService $messagingTollfree;

    /**
     * @api
     */
    public MessagingURLDomainsService $messagingURLDomains;

    /**
     * @api
     */
    public MobileNetworkOperatorsService $mobileNetworkOperators;

    /**
     * @api
     */
    public MobilePushCredentialsService $mobilePushCredentials;

    /**
     * @api
     */
    public NetworkCoverageService $networkCoverage;

    /**
     * @api
     */
    public NetworksService $networks;

    /**
     * @api
     */
    public NotificationChannelsService $notificationChannels;

    /**
     * @api
     */
    public NotificationEventConditionsService $notificationEventConditions;

    /**
     * @api
     */
    public NotificationEventsService $notificationEvents;

    /**
     * @api
     */
    public NotificationProfilesService $notificationProfiles;

    /**
     * @api
     */
    public NotificationSettingsService $notificationSettings;

    /**
     * @api
     */
    public NumberBlockOrdersService $numberBlockOrders;

    /**
     * @api
     */
    public NumberLookupService $numberLookup;

    /**
     * @api
     */
    public NumberOrderPhoneNumbersService $numberOrderPhoneNumbers;

    /**
     * @api
     */
    public NumberOrdersService $numberOrders;

    /**
     * @api
     */
    public NumberReservationsService $numberReservations;

    /**
     * @api
     */
    public NumbersFeaturesService $numbersFeatures;

    /**
     * @api
     */
    public OperatorConnectService $operatorConnect;

    /**
     * @api
     */
    public OtaUpdatesService $otaUpdates;

    /**
     * @api
     */
    public OutboundVoiceProfilesService $outboundVoiceProfiles;

    /**
     * @api
     */
    public PaymentService $payment;

    /**
     * @api
     */
    public PhoneNumberBlocksService $phoneNumberBlocks;

    /**
     * @api
     */
    public PhoneNumbersService $phoneNumbers;

    /**
     * @api
     */
    public PhoneNumbersRegulatoryRequirementsService $phoneNumbersRegulatoryRequirements;

    /**
     * @api
     */
    public PortabilityChecksService $portabilityChecks;

    /**
     * @api
     */
    public PortingService $porting;

    /**
     * @api
     */
    public PortingOrdersService $portingOrders;

    /**
     * @api
     */
    public PortingPhoneNumbersService $portingPhoneNumbers;

    /**
     * @api
     */
    public PortoutsService $portouts;

    /**
     * @api
     */
    public PrivateWirelessGatewaysService $privateWirelessGateways;

    /**
     * @api
     */
    public PublicInternetGatewaysService $publicInternetGateways;

    /**
     * @api
     */
    public QueuesService $queues;

    /**
     * @api
     */
    public RcsService $rcs;

    /**
     * @api
     */
    public RecordingTranscriptionsService $recordingTranscriptions;

    /**
     * @api
     */
    public RecordingsService $recordings;

    /**
     * @api
     */
    public RegionsService $regions;

    /**
     * @api
     */
    public RegulatoryRequirementsService $regulatoryRequirements;

    /**
     * @api
     */
    public ReportsService $reports;

    /**
     * @api
     */
    public SpeechToTextService $speechToText;

    /**
     * @api
     */
    public RequirementGroupsService $requirementGroups;

    /**
     * @api
     */
    public RequirementTypesService $requirementTypes;

    /**
     * @api
     */
    public RequirementsService $requirements;

    /**
     * @api
     */
    public RoomCompositionsService $roomCompositions;

    /**
     * @api
     */
    public RoomParticipantsService $roomParticipants;

    /**
     * @api
     */
    public RoomRecordingsService $roomRecordings;

    /**
     * @api
     */
    public RoomsService $rooms;

    /**
     * @api
     */
    public SetiService $seti;

    /**
     * @api
     */
    public ShortCodesService $shortCodes;

    /**
     * @api
     */
    public SimCardDataUsageNotificationsService $simCardDataUsageNotifications;

    /**
     * @api
     */
    public SimCardGroupsService $simCardGroups;

    /**
     * @api
     */
    public SimCardOrderPreviewService $simCardOrderPreview;

    /**
     * @api
     */
    public SimCardOrdersService $simCardOrders;

    /**
     * @api
     */
    public SimCardsService $simCards;

    /**
     * @api
     */
    public SiprecConnectorsService $siprecConnectors;

    /**
     * @api
     */
    public StorageService $storage;

    /**
     * @api
     */
    public SubNumberOrdersService $subNumberOrders;

    /**
     * @api
     */
    public SubNumberOrdersReportService $subNumberOrdersReport;

    /**
     * @api
     */
    public TelephonyCredentialsService $telephonyCredentials;

    /**
     * @api
     */
    public TexmlService $texml;

    /**
     * @api
     */
    public TexmlApplicationsService $texmlApplications;

    /**
     * @api
     */
    public TextToSpeechService $textToSpeech;

    /**
     * @api
     */
    public UsageReportsService $usageReports;

    /**
     * @api
     */
    public UserAddressesService $userAddresses;

    /**
     * @api
     */
    public UserTagsService $userTags;

    /**
     * @api
     */
    public VerificationsService $verifications;

    /**
     * @api
     */
    public VerifiedNumbersService $verifiedNumbers;

    /**
     * @api
     */
    public VerifyProfilesService $verifyProfiles;

    /**
     * @api
     */
    public VirtualCrossConnectsService $virtualCrossConnects;

    /**
     * @api
     */
    public VirtualCrossConnectsCoverageService $virtualCrossConnectsCoverage;

    /**
     * @api
     */
    public WebhookDeliveriesService $webhookDeliveries;

    /**
     * @api
     */
    public WireguardInterfacesService $wireguardInterfaces;

    /**
     * @api
     */
    public WireguardPeersService $wireguardPeers;

    /**
     * @api
     */
    public WirelessService $wireless;

    /**
     * @api
     */
    public WirelessBlocklistValuesService $wirelessBlocklistValues;

    /**
     * @api
     */
    public WirelessBlocklistsService $wirelessBlocklists;

    /**
     * @api
     */
    public WellKnownService $wellKnown;

    /**
     * @api
     */
    public InexplicitNumberOrdersService $inexplicitNumberOrders;

    /**
     * @api
     */
    public MobilePhoneNumbersService $mobilePhoneNumbers;

    /**
     * @api
     */
    public MobileVoiceConnectionsService $mobileVoiceConnections;

    /**
     * @api
     */
    public Messaging10dlcService $messaging10dlc;

    /**
     * @api
     */
    public OrganizationsService $organizations;

    /**
     * @api
     */
    public AlphanumericSenderIDsService $alphanumericSenderIDs;

    /**
     * @api
     */
    public MessagingProfileMetricsService $messagingProfileMetrics;

    /**
     * @api
     */
    public SessionAnalysisService $sessionAnalysis;

    /**
     * @api
     */
    public WhatsappService $whatsapp;

    /**
     * @api
     */
    public WhatsappMessageTemplatesService $whatsappMessageTemplates;

    /**
     * @api
     */
    public X402Service $x402;

    /**
     * @api
     */
    public VoiceClonesService $voiceClones;

    /**
     * @api
     */
    public VoiceDesignsService $voiceDesigns;

    /**
     * @api
     */
    public TrafficPolicyProfilesService $trafficPolicyProfiles;

    /**
     * @api
     */
    public EnterprisesService $enterprises;

    /**
     * @api
     */
    public ReputationService $reputation;

    /**
     * @api
     */
    public TermsOfServiceService $termsOfService;

    /**
     * @api
     */
    public PronunciationDictsService $pronunciationDicts;

    /**
     * @api
     */
    public UacConnectionsService $uacConnections;

    /**
     * @api
     */
    public VoiceSDKCallReportsService $voiceSDKCallReports;

    /**
     * @api
     */
    public CallReasonsService $callReasons;

    /**
     * @api
     */
    public DirService $dir;

    /**
     * @api
     */
    public InfringementClaimsService $infringementClaims;

    /**
     * @api
     */
    public EmailBlocksService $emailBlocks;

    /**
     * @api
     */
    public EmailDomainsService $emailDomains;

    /**
     * @api
     */
    public EmailEventsService $emailEvents;

    /**
     * @api
     */
    public EmailInboxesService $emailInboxes;

    /**
     * @api
     */
    public EmailMessagesService $emailMessages;

    /**
     * @api
     */
    public EmailTemplatesService $emailTemplates;

    /**
     * @api
     */
    public EmailThreadsService $emailThreads;

    /**
     * @api
     */
    public EmailUnsubscribeGroupsService $emailUnsubscribeGroups;

    /**
     * @api
     */
    public EmailValidationsService $emailValidations;

    /**
     * @api
     */
    public PricingService $pricing;

    /**
     * @api
     */
    public WebSearchService $webSearch;

    /**
     * @api
     */
    public MeetingSessionsService $meetingSessions;

    /**
     * @api
     */
    public ExternalRequirementsService $externalRequirements;

    /**
     * @api
     */
    public ComputeService $compute;

    /**
     * @api
     */
    public NoiseSuppressionEnginesService $noiseSuppressionEngines;

    /**
     * @api
     */
    public BotChallengeService $botChallenge;

    /**
     * @api
     */
    public BotSessionsService $botSessions;

    /**
     * @api
     */
    public BotSignupService $botSignup;

    /**
     * @api
     */
    public MachinePaymentsService $machinePayments;

    /**
     * @api
     */
    public SpendLimitsService $spendLimits;

    /**
     * @api
     */
    public LlmTokenGatewayService $llmTokenGateway;

    /**
     * @api
     */
    public SipRegistrationStatusService $sipRegistrationStatus;

    /**
     * @api
     */
    public DialMetricsService $dialMetrics;

    /**
     * @api
     */
    public TailscaleSubnetRoutersService $tailscaleSubnetRouters;

    /**
     * @api
     */
    public ArtifactDownloadsService $artifactDownloads;

    /**
     * @api
     */
    public EmailService $email;

    /**
     * @api
     */
    public NetworkRoutesService $networkRoutes;

    /**
     * @api
     */
    public PayConnectorsService $payConnectors;

    /**
     * @api
     */
    public TunnelsService $tunnels;

    /**
     * @api
     */
    public UserProfileService $userProfile;

    /**
     * @api
     */
    public AgentGatewaysService $agentGateways;

    /**
     * @api
     */
    public CalendarConnectionsService $calendarConnections;

    /**
     * @api
     */
    public MeetingBotService $meetingBot;

    /**
     * @api
     */
    public DNSServersService $dnsServers;

    /**
     * @api
     */
    public IamService $iam;

    /**
     * @api
     */
    public SttIntegrationsService $sttIntegrations;

    /**
     * @api
     */
    public AudioWatermarkDetectionsService $audioWatermarkDetections;

    /**
     * @api
     */
    public AgentReposService $agentRepos;

    /**
     * @api
     */
    public MeetingBotLoginGroupsService $meetingBotLoginGroups;

    /**
     * @api
     */
    public VoiceSamplesService $voiceSamples;

    private ?string $oauthAccessToken = null;

    private ?int $oauthTokenExpiresAt = null;

    /**
     * @param RequestOpts|null $requestOptions
     */
    public function __construct(
        ?string $apiKey = null,
        ?string $clientID = null,
        ?string $clientSecret = null,
        ?string $publicKey = null,
        ?string $baseUrl = null,
        RequestOptions|array|null $requestOptions = null,
    ) {
        $this->apiKey = (string) ($apiKey ?? Util::getenv('TELNYX_API_KEY'));
        $this->clientID = (string) ($clientID ?? Util::getenv('TELNYX_CLIENT_ID'));
        $this->clientSecret = (string) ($clientSecret ?? Util::getenv(
            'TELNYX_CLIENT_SECRET'
        ));
        $this->publicKey = (string) ($publicKey ?? Util::getenv(
            'TELNYX_PUBLIC_KEY'
        ));

        $this->baseUrlOverridden = !is_null($baseUrl);

        $baseUrl ??= Util::getenv('TELNYX_BASE_URL') ?: 'https://api.telnyx.com/v2';

        $options = RequestOptions::parse(
            RequestOptions::with(
                uriFactory: Psr17FactoryDiscovery::findUriFactory(),
                streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
                requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
            ),
            $requestOptions,
        );

        $options->transporter ??= new GuzzleHttpClient;

        if (is_null($options->streamingTransporter)) {
            $options->streamingTransporter = new StreamingHttpClient($options->transporter);
        }

        /** @var array<string, string|null> $headers */
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => sprintf('telnyx/PHP %s', VERSION),
            'X-Stainless-Lang' => 'php',
            'X-Stainless-Package-Version' => '8.6.0',
            'X-Stainless-Arch' => Util::machtype(),
            'X-Stainless-OS' => Util::ostype(),
            'X-Stainless-Runtime' => php_sapi_name(),
            'X-Stainless-Runtime-Version' => phpversion(),
        ];

        $customHeadersEnv = Util::getenv('TELNYX_CUSTOM_HEADERS');
        if (null !== $customHeadersEnv) {
            foreach (explode("\n", $customHeadersEnv) as $line) {
                $colon = strpos($line, ':');
                if (false !== $colon) {
                    $headers[trim(substr($line, 0, $colon))] = trim(substr($line, $colon + 1));
                }
            }
        }

        parent::__construct(
            headers: $headers,
            baseUrl: $baseUrl,
            options: $options
        );

        $this->browserSessions = $this->createService(BrowserSessionsService::class);
        $this->legacy = $this->createService(LegacyService::class);
        $this->oauth = $this->createService(OAuthService::class);
        $this->oauthClients = $this->createService(OAuthClientsService::class);
        $this->oauthGrants = $this->createService(OAuthGrantsService::class);
        $this->webhooks = $this->createService(WebhooksService::class);
        $this->accessIPAddress = $this->createService(AccessIPAddressService::class);
        $this->accessIPRanges = $this->createService(AccessIPRangesService::class);
        $this->actions = $this->createService(ActionsService::class);
        $this->addresses = $this->createService(AddressesService::class);
        $this->advancedOrders = $this->createService(AdvancedOrdersService::class);
        $this->ai = $this->createService(AIService::class);
        $this->auditEvents = $this->createService(AuditEventsService::class);
        $this->authenticationProviders = $this->createService(AuthenticationProvidersService::class);
        $this->availablePhoneNumberBlocks = $this->createService(AvailablePhoneNumberBlocksService::class);
        $this->availablePhoneNumbers = $this->createService(AvailablePhoneNumbersService::class);
        $this->balance = $this->createService(BalanceService::class);
        $this->billingGroups = $this->createService(BillingGroupsService::class);
        $this->bulkSimCardActions = $this->createService(BulkSimCardActionsService::class);
        $this->bundlePricing = $this->createService(BundlePricingService::class);
        $this->callControlApplications = $this->createService(CallControlApplicationsService::class);
        $this->callEvents = $this->createService(CallEventsService::class);
        $this->calls = $this->createService(CallsService::class);
        $this->channelZones = $this->createService(ChannelZonesService::class);
        $this->chargesBreakdown = $this->createService(ChargesBreakdownService::class);
        $this->chargesSummary = $this->createService(ChargesSummaryService::class);
        $this->comments = $this->createService(CommentsService::class);
        $this->conferences = $this->createService(ConferencesService::class);
        $this->connections = $this->createService(ConnectionsService::class);
        $this->countryCoverage = $this->createService(CountryCoverageService::class);
        $this->credentialConnections = $this->createService(CredentialConnectionsService::class);
        $this->customStorageCredentials = $this->createService(CustomStorageCredentialsService::class);
        $this->customerServiceRecords = $this->createService(CustomerServiceRecordsService::class);
        $this->detailRecords = $this->createService(DetailRecordsService::class);
        $this->dialogflowConnections = $this->createService(DialogflowConnectionsService::class);
        $this->documentLinks = $this->createService(DocumentLinksService::class);
        $this->documents = $this->createService(DocumentsService::class);
        $this->dynamicEmergencyAddresses = $this->createService(DynamicEmergencyAddressesService::class);
        $this->dynamicEmergencyEndpoints = $this->createService(DynamicEmergencyEndpointsService::class);
        $this->externalConnections = $this->createService(ExternalConnectionsService::class);
        $this->faxApplications = $this->createService(FaxApplicationsService::class);
        $this->faxes = $this->createService(FaxesService::class);
        $this->fqdnConnections = $this->createService(FqdnConnectionsService::class);
        $this->fqdns = $this->createService(FqdnsService::class);
        $this->globalIPAllowedPorts = $this->createService(GlobalIPAllowedPortsService::class);
        $this->globalIPAssignments = $this->createService(GlobalIPAssignmentsService::class);
        $this->globalIPAssignmentsUsage = $this->createService(GlobalIPAssignmentsUsageService::class);
        $this->globalIPHealthCheckTypes = $this->createService(GlobalIPHealthCheckTypesService::class);
        $this->globalIPHealthChecks = $this->createService(GlobalIPHealthChecksService::class);
        $this->globalIPLatency = $this->createService(GlobalIPLatencyService::class);
        $this->globalIPProtocols = $this->createService(GlobalIPProtocolsService::class);
        $this->globalIPs = $this->createService(GlobalIPsService::class);
        $this->inboundChannels = $this->createService(InboundChannelsService::class);
        $this->integrationSecrets = $this->createService(IntegrationSecretsService::class);
        $this->inventoryCoverage = $this->createService(InventoryCoverageService::class);
        $this->invoices = $this->createService(InvoicesService::class);
        $this->ipConnections = $this->createService(IPConnectionsService::class);
        $this->ips = $this->createService(IPsService::class);
        $this->ledgerBillingGroupReports = $this->createService(LedgerBillingGroupReportsService::class);
        $this->list = $this->createService(ListService::class);
        $this->managedAccounts = $this->createService(ManagedAccountsService::class);
        $this->media = $this->createService(MediaService::class);
        $this->messages = $this->createService(MessagesService::class);
        $this->messaging = $this->createService(MessagingService::class);
        $this->messagingHostedNumberOrders = $this->createService(MessagingHostedNumberOrdersService::class);
        $this->messagingHostedNumbers = $this->createService(MessagingHostedNumbersService::class);
        $this->messagingNumbersBulkUpdates = $this->createService(MessagingNumbersBulkUpdatesService::class);
        $this->messagingOptouts = $this->createService(MessagingOptoutsService::class);
        $this->messagingProfiles = $this->createService(MessagingProfilesService::class);
        $this->messagingTollfree = $this->createService(MessagingTollfreeService::class);
        $this->messagingURLDomains = $this->createService(MessagingURLDomainsService::class);
        $this->mobileNetworkOperators = $this->createService(MobileNetworkOperatorsService::class);
        $this->mobilePushCredentials = $this->createService(MobilePushCredentialsService::class);
        $this->networkCoverage = $this->createService(NetworkCoverageService::class);
        $this->networks = $this->createService(NetworksService::class);
        $this->notificationChannels = $this->createService(NotificationChannelsService::class);
        $this->notificationEventConditions = $this->createService(NotificationEventConditionsService::class);
        $this->notificationEvents = $this->createService(NotificationEventsService::class);
        $this->notificationProfiles = $this->createService(NotificationProfilesService::class);
        $this->notificationSettings = $this->createService(NotificationSettingsService::class);
        $this->numberBlockOrders = $this->createService(NumberBlockOrdersService::class);
        $this->numberLookup = $this->createService(NumberLookupService::class);
        $this->numberOrderPhoneNumbers = $this->createService(NumberOrderPhoneNumbersService::class);
        $this->numberOrders = $this->createService(NumberOrdersService::class);
        $this->numberReservations = $this->createService(NumberReservationsService::class);
        $this->numbersFeatures = $this->createService(NumbersFeaturesService::class);
        $this->operatorConnect = $this->createService(OperatorConnectService::class);
        $this->otaUpdates = $this->createService(OtaUpdatesService::class);
        $this->outboundVoiceProfiles = $this->createService(OutboundVoiceProfilesService::class);
        $this->payment = $this->createService(PaymentService::class);
        $this->phoneNumberBlocks = $this->createService(PhoneNumberBlocksService::class);
        $this->phoneNumbers = $this->createService(PhoneNumbersService::class);
        $this->phoneNumbersRegulatoryRequirements = $this->createService(PhoneNumbersRegulatoryRequirementsService::class);
        $this->portabilityChecks = $this->createService(PortabilityChecksService::class);
        $this->porting = $this->createService(PortingService::class);
        $this->portingOrders = $this->createService(PortingOrdersService::class);
        $this->portingPhoneNumbers = $this->createService(PortingPhoneNumbersService::class);
        $this->portouts = $this->createService(PortoutsService::class);
        $this->privateWirelessGateways = $this->createService(PrivateWirelessGatewaysService::class);
        $this->publicInternetGateways = $this->createService(PublicInternetGatewaysService::class);
        $this->queues = $this->createService(QueuesService::class);
        $this->rcs = $this->createService(RcsService::class);
        $this->recordingTranscriptions = $this->createService(RecordingTranscriptionsService::class);
        $this->recordings = $this->createService(RecordingsService::class);
        $this->regions = $this->createService(RegionsService::class);
        $this->regulatoryRequirements = $this->createService(RegulatoryRequirementsService::class);
        $this->reports = $this->createService(ReportsService::class);
        $this->speechToText = $this->createService(SpeechToTextService::class);
        $this->requirementGroups = $this->createService(RequirementGroupsService::class);
        $this->requirementTypes = $this->createService(RequirementTypesService::class);
        $this->requirements = $this->createService(RequirementsService::class);
        $this->roomCompositions = $this->createService(RoomCompositionsService::class);
        $this->roomParticipants = $this->createService(RoomParticipantsService::class);
        $this->roomRecordings = $this->createService(RoomRecordingsService::class);
        $this->rooms = $this->createService(RoomsService::class);
        $this->seti = $this->createService(SetiService::class);
        $this->shortCodes = $this->createService(ShortCodesService::class);
        $this->simCardDataUsageNotifications = $this->createService(SimCardDataUsageNotificationsService::class);
        $this->simCardGroups = $this->createService(SimCardGroupsService::class);
        $this->simCardOrderPreview = $this->createService(SimCardOrderPreviewService::class);
        $this->simCardOrders = $this->createService(SimCardOrdersService::class);
        $this->simCards = $this->createService(SimCardsService::class);
        $this->siprecConnectors = $this->createService(SiprecConnectorsService::class);
        $this->storage = $this->createService(StorageService::class);
        $this->subNumberOrders = $this->createService(SubNumberOrdersService::class);
        $this->subNumberOrdersReport = $this->createService(SubNumberOrdersReportService::class);
        $this->telephonyCredentials = $this->createService(TelephonyCredentialsService::class);
        $this->texml = $this->createService(TexmlService::class);
        $this->texmlApplications = $this->createService(TexmlApplicationsService::class);
        $this->textToSpeech = $this->createService(TextToSpeechService::class);
        $this->usageReports = $this->createService(UsageReportsService::class);
        $this->userAddresses = $this->createService(UserAddressesService::class);
        $this->userTags = $this->createService(UserTagsService::class);
        $this->verifications = $this->createService(VerificationsService::class);
        $this->verifiedNumbers = $this->createService(VerifiedNumbersService::class);
        $this->verifyProfiles = $this->createService(VerifyProfilesService::class);
        $this->virtualCrossConnects = $this->createService(VirtualCrossConnectsService::class);
        $this->virtualCrossConnectsCoverage = $this->createService(VirtualCrossConnectsCoverageService::class);
        $this->webhookDeliveries = $this->createService(WebhookDeliveriesService::class);
        $this->wireguardInterfaces = $this->createService(WireguardInterfacesService::class);
        $this->wireguardPeers = $this->createService(WireguardPeersService::class);
        $this->wireless = $this->createService(WirelessService::class);
        $this->wirelessBlocklistValues = $this->createService(WirelessBlocklistValuesService::class);
        $this->wirelessBlocklists = $this->createService(WirelessBlocklistsService::class);
        $this->wellKnown = $this->createService(WellKnownService::class);
        $this->inexplicitNumberOrders = $this->createService(InexplicitNumberOrdersService::class);
        $this->mobilePhoneNumbers = $this->createService(MobilePhoneNumbersService::class);
        $this->mobileVoiceConnections = $this->createService(MobileVoiceConnectionsService::class);
        $this->messaging10dlc = $this->createService(Messaging10dlcService::class);
        $this->organizations = $this->createService(OrganizationsService::class);
        $this->alphanumericSenderIDs = $this->createService(AlphanumericSenderIDsService::class);
        $this->messagingProfileMetrics = $this->createService(MessagingProfileMetricsService::class);
        $this->sessionAnalysis = $this->createService(SessionAnalysisService::class);
        $this->whatsapp = $this->createService(WhatsappService::class);
        $this->whatsappMessageTemplates = $this->createService(WhatsappMessageTemplatesService::class);
        $this->x402 = $this->createService(X402Service::class);
        $this->voiceClones = $this->createService(VoiceClonesService::class);
        $this->voiceDesigns = $this->createService(VoiceDesignsService::class);
        $this->trafficPolicyProfiles = $this->createService(TrafficPolicyProfilesService::class);
        $this->enterprises = $this->createService(EnterprisesService::class);
        $this->reputation = $this->createService(ReputationService::class);
        $this->termsOfService = $this->createService(TermsOfServiceService::class);
        $this->pronunciationDicts = $this->createService(PronunciationDictsService::class);
        $this->uacConnections = $this->createService(UacConnectionsService::class);
        $this->voiceSDKCallReports = $this->createService(VoiceSDKCallReportsService::class);
        $this->callReasons = $this->createService(CallReasonsService::class);
        $this->dir = $this->createService(DirService::class);
        $this->infringementClaims = $this->createService(InfringementClaimsService::class);
        $this->emailBlocks = $this->createService(EmailBlocksService::class);
        $this->emailDomains = $this->createService(EmailDomainsService::class);
        $this->emailEvents = $this->createService(EmailEventsService::class);
        $this->emailInboxes = $this->createService(EmailInboxesService::class);
        $this->emailMessages = $this->createService(EmailMessagesService::class);
        $this->emailTemplates = $this->createService(EmailTemplatesService::class);
        $this->emailThreads = $this->createService(EmailThreadsService::class);
        $this->emailUnsubscribeGroups = $this->createService(EmailUnsubscribeGroupsService::class);
        $this->emailValidations = $this->createService(EmailValidationsService::class);
        $this->pricing = $this->createService(PricingService::class);
        $this->webSearch = $this->createService(WebSearchService::class);
        $this->meetingSessions = $this->createService(MeetingSessionsService::class);
        $this->externalRequirements = $this->createService(ExternalRequirementsService::class);
        $this->compute = $this->createService(ComputeService::class);
        $this->noiseSuppressionEngines = $this->createService(NoiseSuppressionEnginesService::class);
        $this->botChallenge = $this->createService(BotChallengeService::class);
        $this->botSessions = $this->createService(BotSessionsService::class);
        $this->botSignup = $this->createService(BotSignupService::class);
        $this->machinePayments = $this->createService(MachinePaymentsService::class);
        $this->spendLimits = $this->createService(SpendLimitsService::class);
        $this->llmTokenGateway = $this->createService(LlmTokenGatewayService::class);
        $this->sipRegistrationStatus = $this->createService(SipRegistrationStatusService::class);
        $this->dialMetrics = $this->createService(DialMetricsService::class);
        $this->tailscaleSubnetRouters = $this->createService(TailscaleSubnetRoutersService::class);
        $this->artifactDownloads = $this->createService(ArtifactDownloadsService::class);
        $this->email = $this->createService(EmailService::class);
        $this->networkRoutes = $this->createService(NetworkRoutesService::class);
        $this->payConnectors = $this->createService(PayConnectorsService::class);
        $this->tunnels = $this->createService(TunnelsService::class);
        $this->userProfile = $this->createService(UserProfileService::class);
        $this->agentGateways = $this->createService(AgentGatewaysService::class);
        $this->calendarConnections = $this->createService(CalendarConnectionsService::class);
        $this->meetingBot = $this->createService(MeetingBotService::class);
        $this->dnsServers = $this->createService(DNSServersService::class);
        $this->iam = $this->createService(IamService::class);
        $this->sttIntegrations = $this->createService(SttIntegrationsService::class);
        $this->audioWatermarkDetections = $this->createService(AudioWatermarkDetectionsService::class);
        $this->agentRepos = $this->createService(AgentReposService::class);
        $this->meetingBotLoginGroups = $this->createService(MeetingBotLoginGroupsService::class);
        $this->voiceSamples = $this->createService(VoiceSamplesService::class);
    }

    /** @return array<string,string> */
    protected function authHeaders(): array
    {
        return [...$this->bearerAuth(), ...$this->oauthClientAuth()];
    }

    /** @return array<string,string> */
    protected function bearerAuth(): array
    {
        return $this->apiKey ? ['Authorization' => "Bearer {$this->apiKey}"] : [];
    }

    /** @return array<string,string> */
    protected function oauthClientAuth(): array
    {
        if (!$this->clientID || !$this->clientSecret) {
            return [];
        }

        $token = $this->getOAuthAccessToken();

        return ['Authorization' => "Bearer {$token}"];
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions, NormalizedRequest}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        return parent::buildRequest(
            method: $method,
            path: $path,
            query: $query,
            headers: [...$this->authHeaders(), ...$headers],
            body: $body,
            opts: $opts,
        );
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    private function createService(string $class): object
    {
        $reflection = new \ReflectionClass($class);
        if (!method_exists($reflection, 'newLazyGhost')) {
            return new $class($this);
        }

        $instance = $reflection->newLazyGhost(function (object $service) use ($reflection): void {
            $reflection->getConstructor()?->invoke($service, $this);
        });

        assert($instance instanceof $class);

        return $instance;
    }

    private function getOAuthAccessToken(): string
    {
        if (null !== $this->oauthAccessToken && null !== $this->oauthTokenExpiresAt) {
            if (time() < ($this->oauthTokenExpiresAt - 10)) {
                return $this->oauthAccessToken;
            }
        }

        $this->refreshOAuthToken();

        assert(null !== $this->oauthAccessToken);

        return $this->oauthAccessToken;
    }

    private function refreshOAuthToken(): void
    {
        assert(null !== $this->options->requestFactory && null !== $this->options->streamFactory && null !== $this->options->transporter);

        $credentials = base64_encode("{$this->clientID}:{$this->clientSecret}");
        $tokenUrl = rtrim($this->baseUrl->__toString(), '/').'/oauth/token';

        $request = $this->options->requestFactory->createRequest('POST', $tokenUrl);
        $request = $request->withHeader('Authorization', "Basic {$credentials}");
        $request = $request->withHeader('Content-Type', 'application/x-www-form-urlencoded');

        $body = $this->options->streamFactory->createStream('grant_type=client_credentials');
        $request = $request->withBody($body);

        $response = $this->options->transporter->sendRequest($request);
        $data = json_decode((string) $response->getBody(), true);

        if (!is_array($data)) {
            throw new \RuntimeException('Invalid OAuth token response');
        }

        $accessToken = $data['access_token'] ?? null;
        if (!is_string($accessToken)) {
            throw new \RuntimeException('Failed to obtain OAuth access token');
        }

        $this->oauthAccessToken = $accessToken;
        $expiresIn = $data['expires_in'] ?? 3600;
        $this->oauthTokenExpiresAt = time() + (is_int($expiresIn) ? $expiresIn : 3600);
    }
}
