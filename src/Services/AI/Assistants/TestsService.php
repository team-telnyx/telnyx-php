<?php

declare(strict_types=1);

namespace Telnyx\Services\AI\Assistants;

use Telnyx\AI\Assistants\Tests\AssistantTest;
use Telnyx\AI\Assistants\Tests\TelnyxConversationChannel;
use Telnyx\AI\Assistants\Tests\TestCreateParams\Rubric;
use Telnyx\Client;
use Telnyx\Core\Exceptions\APIException;
use Telnyx\Core\Omitted;
use Telnyx\DefaultFlatPagination;
use Telnyx\RequestOptions;
use Telnyx\ServiceContracts\AI\Assistants\TestsContract;
use Telnyx\Services\AI\Assistants\Tests\RunsService;
use Telnyx\Services\AI\Assistants\Tests\TestSuitesService;

/**
 * Configure AI assistant specifications.
 *
 * @phpstan-import-type RubricShape from \Telnyx\AI\Assistants\Tests\TestCreateParams\Rubric
 * @phpstan-import-type RubricShape from \Telnyx\AI\Assistants\Tests\TestUpdateParams\Rubric as RubricShape1
 * @phpstan-import-type RequestOpts from \Telnyx\RequestOptions
 */
final class TestsService implements TestsContract
{
    /**
     * @api
     */
    public TestsRawService $raw;

    /**
     * @api
     */
    public TestSuitesService $testSuites;

    /**
     * @api
     */
    public RunsService $runs;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TestsRawService($client);
        $this->testSuites = new TestSuitesService($client);
        $this->runs = new RunsService($client);
    }

    /**
     * @api
     *
     * Creates a comprehensive test configuration for evaluating AI assistant performance
     *
     * @param string $destination Body param: The target destination for the test conversation. Use the assistant ID for `web_chat` (the default channel), or an E.164 phone number for `phone_call`.
     * @param string $instructions Body param: Detailed instructions that define the test scenario and what the assistant should accomplish. This guides the test execution and evaluation.
     * @param string $name Body param: A descriptive name for the assistant test. This will be used to identify the test in the UI and reports.
     * @param list<Rubric|RubricShape> $rubric Body param: Evaluation criteria used to assess the assistant's performance. Each rubric item contains a name and specific criteria for evaluation.
     * @param string $description Body param: Optional detailed description of what this test evaluates and its purpose. Helps team members understand the test's objectives.
     * @param int $maxDurationSeconds Body param: Maximum duration in seconds that the test conversation should run before timing out. If not specified, uses system default timeout.
     * @param TelnyxConversationChannel|value-of<TelnyxConversationChannel> $telnyxConversationChannel Body param: The communication channel through which the test will be conducted. Determines how the assistant will receive and respond to test messages.
     * @param string $testSuite Body param: Optional test suite name to group related tests together. Useful for organizing tests by feature, team, or release cycle.
     * @param string $idempotencyKey Header param: Optional opaque, unquoted key for safely retrying the same logical request. Keys must contain 1 to 255 letters, numbers, hyphens, or underscores. Generate a unique UUID v4 for each operation and reuse it only when retrying that operation with the same request. Invalid headers—including duplicate, empty, malformed, or overlong values—return 400 with error code 10015. A request already in progress with the same key returns 409; reusing the key with a different request returns 422. Only successful responses are replayed, for up to 24 hours. Do not include sensitive data in the key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $destination,
        string $instructions,
        string $name,
        array $rubric,
        ?string $description = null,
        ?int $maxDurationSeconds = null,
        TelnyxConversationChannel|string|null $telnyxConversationChannel = null,
        ?string $testSuite = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): AssistantTest {
        $params = array_filter(
            [
                'destination' => $destination,
                'instructions' => $instructions,
                'name' => $name,
                'rubric' => $rubric,
                'description' => $description ?? Omitted::VALUE,
                'maxDurationSeconds' => $maxDurationSeconds ?? Omitted::VALUE,
                'telnyxConversationChannel' => $telnyxConversationChannel ?? Omitted::VALUE,
                'testSuite' => $testSuite ?? Omitted::VALUE,
                'idempotencyKey' => $idempotencyKey ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieves detailed information about a specific assistant test
     *
     * @param string $testID unique identifier of the test
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $testID,
        RequestOptions|array|null $requestOptions = null
    ): AssistantTest {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($testID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Updates an existing assistant test configuration with new settings
     *
     * @param string $testID unique identifier of the test
     * @param string $description updated description of the test's purpose and evaluation criteria
     * @param string $destination updated target destination for test conversations
     * @param string $instructions updated test scenario instructions and objectives
     * @param int $maxDurationSeconds updated maximum test duration in seconds
     * @param string $name Updated name for the assistant test. Must be unique and descriptive.
     * @param list<\Telnyx\AI\Assistants\Tests\TestUpdateParams\Rubric|RubricShape1> $rubric updated evaluation criteria for assessing assistant performance
     * @param TelnyxConversationChannel|value-of<TelnyxConversationChannel> $telnyxConversationChannel updated communication channel for the test execution
     * @param string $testSuite updated test suite assignment for better organization
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $testID,
        ?string $description = null,
        ?string $destination = null,
        ?string $instructions = null,
        ?int $maxDurationSeconds = null,
        ?string $name = null,
        ?array $rubric = null,
        TelnyxConversationChannel|string|null $telnyxConversationChannel = null,
        ?string $testSuite = null,
        RequestOptions|array|null $requestOptions = null,
    ): AssistantTest {
        $params = array_filter(
            [
                'description' => $description ?? Omitted::VALUE,
                'destination' => $destination ?? Omitted::VALUE,
                'instructions' => $instructions ?? Omitted::VALUE,
                'maxDurationSeconds' => $maxDurationSeconds ?? Omitted::VALUE,
                'name' => $name ?? Omitted::VALUE,
                'rubric' => $rubric ?? Omitted::VALUE,
                'telnyxConversationChannel' => $telnyxConversationChannel ?? Omitted::VALUE,
                'testSuite' => $testSuite ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($testID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieves a paginated list of assistant tests with optional filtering capabilities
     *
     * @param string $destination Filter tests by destination (phone number, webhook URL, etc.)
     * @param string $telnyxConversationChannel Filter tests by communication channel (e.g., 'web_chat', 'sms')
     * @param string $testSuite Filter tests by test suite name
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultFlatPagination<AssistantTest>
     *
     * @throws APIException
     */
    public function list(
        ?string $destination = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?string $telnyxConversationChannel = null,
        ?string $testSuite = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultFlatPagination {
        $params = array_filter(
            [
                'destination' => $destination ?? Omitted::VALUE,
                'pageNumber' => $pageNumber ?? Omitted::VALUE,
                'pageSize' => $pageSize ?? Omitted::VALUE,
                'telnyxConversationChannel' => $telnyxConversationChannel ?? Omitted::VALUE,
                'testSuite' => $testSuite ?? Omitted::VALUE,
            ],
            static fn ($value) => Omitted::VALUE !== $value,
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Permanently removes an assistant test and all associated data
     *
     * @param string $testID unique identifier of the test
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $testID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($testID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
