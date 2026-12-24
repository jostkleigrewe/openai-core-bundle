<?php

declare(strict_types=1);

namespace Jostkleigrewe\OpenAiCoreBundle\Tests;

use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * DE: Merkt sich die angefragten Adressen und liefert eine feste Chat-Antwort.
 * EN: Records the requested URLs and returns a fixed chat completion.
 */
final class MockResponseFactory
{
    public const CHAT_COMPLETION = '{"id":"chat-1","choices":[{"finish_reason":"stop","index":0,"message":{"content":"Hallo","role":"assistant"}}],"created":1700000000,"model":"gpt-4","object":"chat.completion","usage":{"completion_tokens":2,"prompt_tokens":1,"total_tokens":3}}';

    /** @var list<string> */
    public array $requestedUrls = [];

    public function __invoke(string $method, string $url): MockResponse
    {
        $this->requestedUrls[] = $url;

        return new MockResponse(self::CHAT_COMPLETION);
    }
}
