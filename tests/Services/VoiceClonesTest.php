<?php

namespace Tests\Services;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Telnyx\Client;
use Telnyx\Core\FileParam;
use Telnyx\Core\Util;
use Telnyx\DefaultFlatPagination;
use Telnyx\VoiceClones\VoiceCloneData;
use Telnyx\VoiceClones\VoiceCloneResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class VoiceClonesTest extends TestCase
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

        $result = $this->client->voiceClones->create(
            voiceCloneRequest: [
                'gender' => 'male',
                'language' => 'en',
                'name' => 'clone-narrator',
                'voiceDesignID' => '550e8400-e29b-41d4-a716-446655440000',
                'provider' => 'telnyx',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->create(
            voiceCloneRequest: [
                'gender' => 'male',
                'language' => 'en',
                'name' => 'clone-narrator',
                'voiceDesignID' => '550e8400-e29b-41d4-a716-446655440000',
                'provider' => 'telnyx',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->update(
            '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e',
            name: 'updated-clone'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->update(
            '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e',
            name: 'updated-clone',
            gender: 'male',
            language: 'language',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $page = $this->client->voiceClones->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultFlatPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(VoiceCloneData::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->delete(
            '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testCreateFromUpload(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->createFromUpload(
            voiceCloneUploadRequest: [
                'audioFile' => FileParam::fromString('Example data', filename: uniqid('file-upload-', true)),
                'gender' => 'male',
                'language' => 'en',
                'name' => 'My cloned voice',
                'provider' => 'telnyx',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testCreateFromUploadWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->createFromUpload(
            voiceCloneUploadRequest: [
                'audioFile' => FileParam::fromString('Example data', filename: uniqid('file-upload-', true)),
                'gender' => 'male',
                'language' => 'en',
                'name' => 'My cloned voice',
                'provider' => 'telnyx',
                'label' => 'label',
                'modelID' => 'Qwen3TTS',
                'refText' => 'ref_text',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testDownloadSample(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->downloadSample(
            '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testFromSample(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->fromSample(
            name: 'Narrator (Qwen3TTS)',
            voiceSampleID: '7a1c2e4b-5d6f-4a8b-9c0d-1e2f3a4b5c6d',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }

    #[Test]
    public function testFromSampleWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->voiceClones->fromSample(
            name: 'Narrator (Qwen3TTS)',
            voiceSampleID: '7a1c2e4b-5d6f-4a8b-9c0d-1e2f3a4b5c6d',
            gender: 'female',
            label: 'label',
            language: 'language',
            modelID: 'Qwen3TTS',
            provider: 'telnyx',
            refText: 'ref_text',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(VoiceCloneResponse::class, $result);
    }
}
