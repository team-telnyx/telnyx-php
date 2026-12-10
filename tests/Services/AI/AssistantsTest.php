<?php

namespace Tests\Services\AI;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\AI\Assistants\AssistantChatResponse;
use Telnyx\AI\Assistants\AssistantDeleteResponse;
use Telnyx\AI\Assistants\AssistantSendSMSResponse;
use Telnyx\AI\Assistants\AssistantsList;
use Telnyx\AI\Assistants\AssistantWhatsappResponse;
use Telnyx\AI\Assistants\AuthenticationMethod;
use Telnyx\AI\Assistants\EnabledFeatures;
use Telnyx\AI\Assistants\InferenceEmbedding;
use Telnyx\AI\Assistants\ObservabilityStatus;
use Telnyx\AI\Assistants\PromptSyncStatus;
use Telnyx\Client;
use Telnyx\Core\Util;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class AssistantsTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'My API Key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testCreate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->create(
            instructions: 'instructions',
            name: 'name'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(InferenceEmbedding::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->create(
            instructions: 'instructions',
            name: 'name',
            a2aAgents: [
                [
                    'name' => 'billing_agent',
                    'url' => 'https://agents.example.com',
                    'async' => true,
                    'headers' => [
                        [
                            'name' => 'X-Api-Key',
                            'value' => '{{#integration_secret}}my_agent_api_key{{/integration_secret}}',
                        ],
                    ],
                    'messages' => [
                        ['content' => 'x', 'type' => 'request_start', 'timingMs' => 100],
                    ],
                    'pollIntervalMs' => 500,
                    'timeoutMs' => 30000,
                ],
            ],
            avatarSettings: [
                'avatarID' => 'elena',
                'model' => 'foxtrot-1',
                'provider' => 'telnyx',
                'backgroundColor' => '#1F1F1F',
                'backgroundID' => 'office',
            ],
            conversationFlow: [
                'nodes' => [
                    [
                        'id' => 'n_intake',
                        'instructions' => 'Greet the caller and ask what they\'re calling about.',
                        'externalLlm' => [
                            'baseURL' => 'base_url',
                            'model' => 'model',
                            'authenticationMethod' => AuthenticationMethod::TOKEN,
                            'certificateRef' => 'certificate_ref',
                            'extraHeaders' => ['foo' => '>Q0]'],
                            'forwardMetadata' => true,
                            'llmAPIKeyRef' => 'llm_api_key_ref',
                            'tokenRetrievalURL' => 'token_retrieval_url',
                        ],
                        'instructionsMode' => 'replace',
                        'llmAPIKeyRef' => 'my-key-ref',
                        'model' => 'moonshotai/Kimi-K2.6',
                        'name' => 'Intake',
                        'position' => ['x' => 120, 'y' => 80],
                        'sharedToolIDs' => ['tool-faq-kb'],
                        'toolsMode' => 'replace',
                        'transcription' => [
                            'apiKeyRef' => 'api_key_ref',
                            'challenger' => [
                                'model' => 'deepgram/nova-3',
                                'language' => 'en',
                                'rule' => 'best_turn',
                                'settings' => [
                                    'context' => 'context',
                                    'eagerEotThreshold' => 0.3,
                                    'enableEndpointDetection' => true,
                                    'endOfTurnConfidenceThreshold' => 0,
                                    'eotThreshold' => 0.5,
                                    'eotTimeoutMs' => 500,
                                    'interimResults' => true,
                                    'keyterm' => 'keyterm',
                                    'languageHints' => ['string'],
                                    'maxEndpointDelayMs' => 500,
                                    'maxTurnSilence' => 100,
                                    'minTurnSilence' => 100,
                                    'numerals' => true,
                                    'prompt' => 'prompt',
                                    'removeDisfluencies' => true,
                                    'smartFormat' => true,
                                ],
                            ],
                            'fallbackModels' => [
                                [
                                    'model' => 'deepgram/nova-3',
                                    'language' => 'en',
                                    'settings' => [
                                        'context' => 'context',
                                        'eagerEotThreshold' => 0.3,
                                        'enableEndpointDetection' => true,
                                        'endOfTurnConfidenceThreshold' => 0,
                                        'eotThreshold' => 0.5,
                                        'eotTimeoutMs' => 500,
                                        'interimResults' => true,
                                        'keyterm' => 'Telnyx,VoIP,SIP',
                                        'languageHints' => ['string'],
                                        'maxEndpointDelayMs' => 500,
                                        'maxTurnSilence' => 100,
                                        'minTurnSilence' => 100,
                                        'numerals' => true,
                                        'prompt' => 'prompt',
                                        'removeDisfluencies' => true,
                                        'smartFormat' => true,
                                    ],
                                ],
                                [
                                    'model' => 'soniox/stt-rt-v5',
                                    'language' => 'en',
                                    'settings' => [
                                        'context' => 'Telnyx,VoIP,SIP',
                                        'eagerEotThreshold' => 0.3,
                                        'enableEndpointDetection' => true,
                                        'endOfTurnConfidenceThreshold' => 0,
                                        'eotThreshold' => 0.5,
                                        'eotTimeoutMs' => 500,
                                        'interimResults' => true,
                                        'keyterm' => 'keyterm',
                                        'languageHints' => ['string'],
                                        'maxEndpointDelayMs' => 500,
                                        'maxTurnSilence' => 100,
                                        'minTurnSilence' => 100,
                                        'numerals' => true,
                                        'prompt' => 'prompt',
                                        'removeDisfluencies' => true,
                                        'smartFormat' => true,
                                    ],
                                ],
                            ],
                            'language' => 'language',
                            'model' => 'my-whisper-engine/large-v3',
                            'region' => 'region',
                            'settings' => [
                                'context' => 'context',
                                'eagerEotThreshold' => 0.3,
                                'enableEndpointDetection' => true,
                                'endOfTurnConfidenceThreshold' => 0,
                                'eotThreshold' => 0.5,
                                'eotTimeoutMs' => 500,
                                'interimResults' => true,
                                'keyterm' => 'keyterm',
                                'languageHints' => ['string'],
                                'maxEndpointDelayMs' => 500,
                                'maxTurnSilence' => 100,
                                'minTurnSilence' => 100,
                                'numerals' => true,
                                'prompt' => 'prompt',
                                'removeDisfluencies' => true,
                                'smartFormat' => true,
                            ],
                        ],
                        'type' => 'prompt',
                        'voiceSettings' => [
                            'voice' => 'voice',
                            'apiKeyRef' => 'api_key_ref',
                            'backgroundAudio' => [
                                'type' => 'predefined_media',
                                'value' => 'silence',
                                'volume' => 0.1,
                            ],
                            'expressiveMode' => true,
                            'language' => 'language',
                            'languageBoost' => 'auto',
                            'languageVoices' => [
                                [
                                    'language' => 'se',
                                    'voice' => 'voice',
                                    'apiKeyRef' => 'api_key_ref',
                                    'expressiveMode' => true,
                                    'languageBoost' => 'auto',
                                    'region' => 'global',
                                    'repetitionPenalty' => 1,
                                    'similarityBoost' => 0,
                                    'style' => 0,
                                    'temperature' => 0,
                                    'topP' => 1,
                                    'useSpeakerBoost' => true,
                                    'voiceSpeed' => 1,
                                ],
                            ],
                            'similarityBoost' => 0,
                            'style' => 0,
                            'temperature' => 0,
                            'toolCallAudio' => [
                                'type' => 'predefined_media',
                                'value' => 'typing',
                                'volume' => 0.5,
                            ],
                            'useSpeakerBoost' => true,
                            'voiceSpeed' => 0,
                        ],
                    ],
                    [
                        'id' => 'n_billing',
                        'instructions' => 'Focus on billing questions. Look up the caller\'s latest invoice with the billing tool before answering.',
                        'externalLlm' => [
                            'baseURL' => 'base_url',
                            'model' => 'model',
                            'authenticationMethod' => AuthenticationMethod::TOKEN,
                            'certificateRef' => 'certificate_ref',
                            'extraHeaders' => ['foo' => '>Q0]'],
                            'forwardMetadata' => true,
                            'llmAPIKeyRef' => 'llm_api_key_ref',
                            'tokenRetrievalURL' => 'token_retrieval_url',
                        ],
                        'instructionsMode' => 'append',
                        'llmAPIKeyRef' => 'my-key-ref',
                        'model' => 'moonshotai/Kimi-K2.6',
                        'name' => 'Billing',
                        'position' => ['x' => 420, 'y' => 80],
                        'sharedToolIDs' => ['tool-billing-lookup'],
                        'toolsMode' => 'append',
                        'transcription' => [
                            'apiKeyRef' => 'api_key_ref',
                            'challenger' => [
                                'model' => 'deepgram/nova-3',
                                'language' => 'en',
                                'rule' => 'best_turn',
                                'settings' => [
                                    'context' => 'context',
                                    'eagerEotThreshold' => 0.3,
                                    'enableEndpointDetection' => true,
                                    'endOfTurnConfidenceThreshold' => 0,
                                    'eotThreshold' => 0.5,
                                    'eotTimeoutMs' => 500,
                                    'interimResults' => true,
                                    'keyterm' => 'keyterm',
                                    'languageHints' => ['string'],
                                    'maxEndpointDelayMs' => 500,
                                    'maxTurnSilence' => 100,
                                    'minTurnSilence' => 100,
                                    'numerals' => true,
                                    'prompt' => 'prompt',
                                    'removeDisfluencies' => true,
                                    'smartFormat' => true,
                                ],
                            ],
                            'fallbackModels' => [
                                [
                                    'model' => 'deepgram/nova-3',
                                    'language' => 'en',
                                    'settings' => [
                                        'context' => 'context',
                                        'eagerEotThreshold' => 0.3,
                                        'enableEndpointDetection' => true,
                                        'endOfTurnConfidenceThreshold' => 0,
                                        'eotThreshold' => 0.5,
                                        'eotTimeoutMs' => 500,
                                        'interimResults' => true,
                                        'keyterm' => 'Telnyx,VoIP,SIP',
                                        'languageHints' => ['string'],
                                        'maxEndpointDelayMs' => 500,
                                        'maxTurnSilence' => 100,
                                        'minTurnSilence' => 100,
                                        'numerals' => true,
                                        'prompt' => 'prompt',
                                        'removeDisfluencies' => true,
                                        'smartFormat' => true,
                                    ],
                                ],
                                [
                                    'model' => 'soniox/stt-rt-v5',
                                    'language' => 'en',
                                    'settings' => [
                                        'context' => 'Telnyx,VoIP,SIP',
                                        'eagerEotThreshold' => 0.3,
                                        'enableEndpointDetection' => true,
                                        'endOfTurnConfidenceThreshold' => 0,
                                        'eotThreshold' => 0.5,
                                        'eotTimeoutMs' => 500,
                                        'interimResults' => true,
                                        'keyterm' => 'keyterm',
                                        'languageHints' => ['string'],
                                        'maxEndpointDelayMs' => 500,
                                        'maxTurnSilence' => 100,
                                        'minTurnSilence' => 100,
                                        'numerals' => true,
                                        'prompt' => 'prompt',
                                        'removeDisfluencies' => true,
                                        'smartFormat' => true,
                                    ],
                                ],
                            ],
                            'language' => 'language',
                            'model' => 'my-whisper-engine/large-v3',
                            'region' => 'region',
                            'settings' => [
                                'context' => 'context',
                                'eagerEotThreshold' => 0.3,
                                'enableEndpointDetection' => true,
                                'endOfTurnConfidenceThreshold' => 0,
                                'eotThreshold' => 0.5,
                                'eotTimeoutMs' => 500,
                                'interimResults' => true,
                                'keyterm' => 'keyterm',
                                'languageHints' => ['string'],
                                'maxEndpointDelayMs' => 500,
                                'maxTurnSilence' => 100,
                                'minTurnSilence' => 100,
                                'numerals' => true,
                                'prompt' => 'prompt',
                                'removeDisfluencies' => true,
                                'smartFormat' => true,
                            ],
                        ],
                        'type' => 'prompt',
                        'voiceSettings' => [
                            'voice' => 'voice',
                            'apiKeyRef' => 'api_key_ref',
                            'backgroundAudio' => [
                                'type' => 'predefined_media',
                                'value' => 'silence',
                                'volume' => 0.1,
                            ],
                            'expressiveMode' => true,
                            'language' => 'language',
                            'languageBoost' => 'auto',
                            'languageVoices' => [
                                [
                                    'language' => 'se',
                                    'voice' => 'voice',
                                    'apiKeyRef' => 'api_key_ref',
                                    'expressiveMode' => true,
                                    'languageBoost' => 'auto',
                                    'region' => 'global',
                                    'repetitionPenalty' => 1,
                                    'similarityBoost' => 0,
                                    'style' => 0,
                                    'temperature' => 0,
                                    'topP' => 1,
                                    'useSpeakerBoost' => true,
                                    'voiceSpeed' => 1,
                                ],
                            ],
                            'similarityBoost' => 0,
                            'style' => 0,
                            'temperature' => 0,
                            'toolCallAudio' => [
                                'type' => 'predefined_media',
                                'value' => 'typing',
                                'volume' => 0.5,
                            ],
                            'useSpeakerBoost' => true,
                            'voiceSpeed' => 0,
                        ],
                    ],
                ],
                'startNodeID' => 'n_intake',
                'edges' => [
                    [
                        'id' => 'e_intake_to_billing',
                        'condition' => [
                            'prompt' => 'The caller is asking about a bill or charge.',
                            'type' => 'llm',
                        ],
                        'startNodeID' => 'n_intake',
                        'target' => ['nodeID' => 'n_billing', 'type' => 'node'],
                    ],
                    [
                        'id' => 'e_intake_to_escalation_assistant',
                        'condition' => [
                            'prompt' => 'The caller has explicitly asked for a human.',
                            'type' => 'llm',
                        ],
                        'startNodeID' => 'n_intake',
                        'target' => [
                            'assistantID' => 'assistant-human-handoff',
                            'type' => 'assistant',
                            'position' => ['x' => 600, 'y' => 80],
                            'voiceMode' => 'distinct',
                        ],
                    ],
                ],
            ],
            delegationSettings: [
                'enabled' => true,
                'externalLlm' => [
                    'baseURL' => 'base_url',
                    'model' => 'model',
                    'authenticationMethod' => AuthenticationMethod::TOKEN,
                    'certificateRef' => 'certificate_ref',
                    'extraHeaders' => ['foo' => '>Q0]'],
                    'forwardMetadata' => true,
                    'llmAPIKeyRef' => 'llm_api_key_ref',
                    'tokenRetrievalURL' => 'token_retrieval_url',
                ],
                'instructions' => 'instructions',
                'llmAPIKeyRef' => 'llm_api_key_ref',
                'mode' => 'telnyx',
                'model' => 'model',
                'speakResults' => true,
            ],
            description: 'description',
            dynamicVariables: ['foo' => 'bar'],
            dynamicVariablesWebhookTimeoutMs: 1,
            dynamicVariablesWebhookURL: 'dynamic_variables_webhook_url',
            enabledFeatures: [EnabledFeatures::TELEPHONY],
            externalLlm: [
                'baseURL' => 'base_url',
                'model' => 'model',
                'authenticationMethod' => AuthenticationMethod::TOKEN,
                'certificateRef' => 'certificate_ref',
                'extraHeaders' => ['foo' => '>Q0]'],
                'forwardMetadata' => true,
                'llmAPIKeyRef' => 'llm_api_key_ref',
                'tokenRetrievalURL' => 'token_retrieval_url',
            ],
            fallbackConfig: [
                'externalLlm' => [
                    'baseURL' => 'base_url',
                    'model' => 'model',
                    'authenticationMethod' => AuthenticationMethod::TOKEN,
                    'certificateRef' => 'certificate_ref',
                    'extraHeaders' => ['foo' => '>Q0]'],
                    'forwardMetadata' => true,
                    'llmAPIKeyRef' => 'llm_api_key_ref',
                    'tokenRetrievalURL' => 'token_retrieval_url',
                ],
                'llmAPIKeyRef' => 'llm_api_key_ref',
                'model' => 'model',
            ],
            greeting: 'greeting',
            insightSettings: [
                'insightGroupID' => 'insight_group_id',
                'model' => 'zai-org/GLM-5.3-Flash',
            ],
            integrations: [
                ['integrationID' => 'integration_id', 'allowedList' => ['string']],
            ],
            interruptionSettings: [
                'disableGreetingInterruption' => true,
                'enable' => true,
                'interruptPredictionThreshold' => 0,
                'startSpeakingPlan' => [
                    'transcriptionEndpointingPlan' => [
                        'onNoPunctuationSeconds' => 0,
                        'onNumberSeconds' => 0,
                        'onPunctuationSeconds' => 0,
                    ],
                    'waitSeconds' => 0,
                ],
            ],
            llmAPIKeyRef: 'llm_api_key_ref',
            mcpServers: [['id' => 'id', 'allowedTools' => ['string']]],
            messagingSettings: [
                'conversationInactivityMinutes' => 1,
                'defaultMessagingProfileID' => 'default_messaging_profile_id',
                'deliveryStatusWebhookURL' => 'delivery_status_webhook_url',
            ],
            model: 'model',
            observabilitySettings: [
                'host' => 'host',
                'promptLabel' => 'prompt_label',
                'promptName' => 'prompt_name',
                'promptSync' => PromptSyncStatus::ENABLED,
                'promptVersion' => 1,
                'publicKeyRef' => 'public_key_ref',
                'secretKeyRef' => 'secret_key_ref',
                'status' => ObservabilityStatus::ENABLED,
            ],
            postConversationSettings: ['enabled' => true],
            privacySettings: [
                'dataRetention' => true,
                'inTransitDataLocality' => true,
                'piiRedaction' => 'disabled',
            ],
            tags: ['string'],
            telephonySettings: [
                'conversationEndedFullHistory' => true,
                'defaultTexmlAppID' => 'default_texml_app_id',
                'disableDtmf' => true,
                'fallbackDestination' => 'fallback_destination',
                'greetingDelayMs' => 0,
                'noiseSuppression' => 'aicoustics',
                'noiseSuppressionConfig' => [
                    'attenuationLimit' => 0,
                    'enhancementLevel' => 0,
                    'family' => 'quail',
                    'mode' => 'advanced',
                    'size' => 'vf',
                ],
                'recordingSettings' => [
                    'channels' => 'single',
                    'enabled' => true,
                    'format' => 'wav',
                    'redaction' => ['pci', 'pii'],
                    'stopOnConversationEnd' => true,
                ],
                'sendConversationMessageEvents' => true,
                'sendMessageHistoryUpdates' => true,
                'supportsUnauthenticatedWebCalls' => true,
                'timeLimitSecs' => 30,
                'userIdleReplySecs' => 0,
                'userIdleTimeoutSecs' => 10,
                'voicemailDetection' => [
                    'onVoicemailDetected' => [
                        'action' => 'stop_assistant',
                        'voicemailMessage' => [
                            'message' => 'message', 'prompt' => 'prompt', 'type' => 'prompt',
                        ],
                    ],
                ],
            ],
            toolIDs: ['string'],
            tools: [
                [
                    'function' => [
                        'name' => 'name',
                        'description' => 'description',
                        'parameters' => ['foo' => 'bar'],
                    ],
                    'type' => 'function',
                ],
            ],
            transcription: [
                'apiKeyRef' => 'api_key_ref',
                'challenger' => [
                    'model' => 'deepgram/nova-3',
                    'language' => 'en',
                    'rule' => 'best_turn',
                    'settings' => [
                        'context' => 'context',
                        'eagerEotThreshold' => 0.3,
                        'enableEndpointDetection' => true,
                        'endOfTurnConfidenceThreshold' => 0,
                        'eotThreshold' => 0.5,
                        'eotTimeoutMs' => 500,
                        'interimResults' => true,
                        'keyterm' => 'keyterm',
                        'languageHints' => ['string'],
                        'maxEndpointDelayMs' => 500,
                        'maxTurnSilence' => 100,
                        'minTurnSilence' => 100,
                        'numerals' => true,
                        'prompt' => 'prompt',
                        'removeDisfluencies' => true,
                        'smartFormat' => true,
                    ],
                ],
                'fallbackModels' => [
                    [
                        'model' => 'deepgram/nova-3',
                        'language' => 'en',
                        'settings' => [
                            'context' => 'context',
                            'eagerEotThreshold' => 0.3,
                            'enableEndpointDetection' => true,
                            'endOfTurnConfidenceThreshold' => 0,
                            'eotThreshold' => 0.5,
                            'eotTimeoutMs' => 500,
                            'interimResults' => true,
                            'keyterm' => 'Telnyx,VoIP,SIP',
                            'languageHints' => ['string'],
                            'maxEndpointDelayMs' => 500,
                            'maxTurnSilence' => 100,
                            'minTurnSilence' => 100,
                            'numerals' => true,
                            'prompt' => 'prompt',
                            'removeDisfluencies' => true,
                            'smartFormat' => true,
                        ],
                    ],
                    [
                        'model' => 'soniox/stt-rt-v5',
                        'language' => 'en',
                        'settings' => [
                            'context' => 'Telnyx,VoIP,SIP',
                            'eagerEotThreshold' => 0.3,
                            'enableEndpointDetection' => true,
                            'endOfTurnConfidenceThreshold' => 0,
                            'eotThreshold' => 0.5,
                            'eotTimeoutMs' => 500,
                            'interimResults' => true,
                            'keyterm' => 'keyterm',
                            'languageHints' => ['string'],
                            'maxEndpointDelayMs' => 500,
                            'maxTurnSilence' => 100,
                            'minTurnSilence' => 100,
                            'numerals' => true,
                            'prompt' => 'prompt',
                            'removeDisfluencies' => true,
                            'smartFormat' => true,
                        ],
                    ],
                ],
                'language' => 'language',
                'model' => 'my-whisper-engine/large-v3',
                'region' => 'region',
                'settings' => [
                    'context' => 'context',
                    'eagerEotThreshold' => 0.3,
                    'enableEndpointDetection' => true,
                    'endOfTurnConfidenceThreshold' => 0,
                    'eotThreshold' => 0.5,
                    'eotTimeoutMs' => 500,
                    'interimResults' => true,
                    'keyterm' => 'keyterm',
                    'languageHints' => ['string'],
                    'maxEndpointDelayMs' => 500,
                    'maxTurnSilence' => 100,
                    'minTurnSilence' => 100,
                    'numerals' => true,
                    'prompt' => 'prompt',
                    'removeDisfluencies' => true,
                    'smartFormat' => true,
                ],
            ],
            voiceSettings: [
                'voice' => 'voice',
                'apiKeyRef' => 'api_key_ref',
                'backgroundAudio' => [
                    'type' => 'predefined_media', 'value' => 'silence', 'volume' => 0.1,
                ],
                'expressiveMode' => true,
                'language' => 'language',
                'languageBoost' => 'auto',
                'languageVoices' => [
                    [
                        'language' => 'se',
                        'voice' => 'voice',
                        'apiKeyRef' => 'api_key_ref',
                        'expressiveMode' => true,
                        'languageBoost' => 'auto',
                        'region' => 'global',
                        'repetitionPenalty' => 1,
                        'similarityBoost' => 0,
                        'style' => 0,
                        'temperature' => 0,
                        'topP' => 1,
                        'useSpeakerBoost' => true,
                        'voiceSpeed' => 1,
                    ],
                ],
                'similarityBoost' => 0,
                'style' => 0,
                'temperature' => 0,
                'toolCallAudio' => [
                    'type' => 'predefined_media', 'value' => 'typing', 'volume' => 0.5,
                ],
                'useSpeakerBoost' => true,
                'voiceSpeed' => 0,
            ],
            websocketSettings: [
                'authRef' => 'auth_ref', 'enabled' => true, 'url' => 'url',
            ],
            widgetSettings: [
                'agentThinkingText' => 'agent_thinking_text',
                'audioVisualizerConfig' => ['color' => 'verdant', 'preset' => 'preset'],
                'defaultState' => 'expanded',
                'giveFeedbackURL' => 'give_feedback_url',
                'logoIconURL' => 'logo_icon_url',
                'position' => 'fixed',
                'reportIssueURL' => 'report_issue_url',
                'speakToInterruptText' => 'speak_to_interrupt_text',
                'startCallText' => 'start_call_text',
                'theme' => 'light',
                'viewHistoryURL' => 'view_history_url',
            ],
            idempotencyKey: '8e03978e-40d5-43e8-bc93-6894a57f9326',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(InferenceEmbedding::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->retrieve('assistant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(InferenceEmbedding::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->update('assistant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(InferenceEmbedding::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantsList::class, $result);
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->delete('assistant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantDeleteResponse::class, $result);
    }

    #[Test]
    public function testChat(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->chat(
            'assistant_id',
            content: 'Tell me a joke about cats',
            conversationID: '42b20469-1215-4a9a-8964-c36f66b406f4',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantChatResponse::class, $result);
    }

    #[Test]
    public function testChatWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->chat(
            'assistant_id',
            content: 'Tell me a joke about cats',
            conversationID: '42b20469-1215-4a9a-8964-c36f66b406f4',
            name: 'Charlie',
            stream: true,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantChatResponse::class, $result);
    }

    #[Test]
    public function testClone(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->clone('assistant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(InferenceEmbedding::class, $result);
    }

    #[Test]
    public function testGetTexml(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->getTexml('assistant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testImports(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->imports(
            apiKeyRef: 'string',
            provider: 'elevenlabs'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantsList::class, $result);
    }

    #[Test]
    public function testImportsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->imports(
            apiKeyRef: 'string',
            provider: 'elevenlabs',
            importIDs: ['string'],
            idempotencyKey: '8e03978e-40d5-43e8-bc93-6894a57f9326',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantsList::class, $result);
    }

    #[Test]
    public function testRestore(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->restore('assistant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(InferenceEmbedding::class, $result);
    }

    #[Test]
    public function testSendSMS(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->sendSMS(
            'assistant_id',
            from: 'From',
            to: 'To'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantSendSMSResponse::class, $result);
    }

    #[Test]
    public function testSendSMSWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->sendSMS(
            'assistant_id',
            from: 'From',
            to: 'To',
            conversationMetadata: ['foo' => 'string'],
            shouldCreateConversation: false,
            text: 'Text',
            idempotencyKey: '8e03978e-40d5-43e8-bc93-6894a57f9326',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantSendSMSResponse::class, $result);
    }

    #[Test]
    public function testWhatsapp(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->whatsapp(
            'assistant_id',
            content: 'Send the login verification code 482913 to the customer.',
            from: '+13125550001',
            to: '+13125550002',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantWhatsappResponse::class, $result);
    }

    #[Test]
    public function testWhatsappWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->ai->assistants->whatsapp(
            'assistant_id',
            content: 'Send the login verification code 482913 to the customer.',
            from: '+13125550001',
            to: '+13125550002',
            conversationMetadata: ['order_id' => 'A1'],
            idempotencyKey: '8e03978e-40d5-43e8-bc93-6894a57f9326',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AssistantWhatsappResponse::class, $result);
    }
}
