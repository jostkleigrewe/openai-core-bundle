<?php

declare(strict_types=1);

namespace Jostkleigrewe\OpenAiCoreBundle\Tests\Unit;

use Jostkleigrewe\OpenAiCoreBundle\Dto\Client\ChatCompletionsV1Response;
use Jostkleigrewe\OpenAiCoreBundle\Dto\Client\Core\Choice;
use Jostkleigrewe\OpenAiCoreBundle\Serializer\OpenAiSerializer;
use Jostkleigrewe\OpenAiCoreBundle\Service\OpenAiSerializerService;
use Jostkleigrewe\OpenAiCoreBundle\Tests\MockResponseFactory;
use PHPUnit\Framework\TestCase;

final class OpenAiSerializerServiceTest extends TestCase
{
    public function testChatCompletionIsReadAndWrittenWithoutLoss(): void
    {
        $service = new OpenAiSerializerService(new OpenAiSerializer());

        $response = $service->deserialize(MockResponseFactory::CHAT_COMPLETION, ChatCompletionsV1Response::class);

        self::assertInstanceOf(ChatCompletionsV1Response::class, $response);
        $choice = $response->getChoices()->first();
        self::assertInstanceOf(Choice::class, $choice);
        self::assertSame('Hallo', $choice->getMessage()->getContent());
        self::assertSame(3, $response->getUsage()->getTotalTokens());
        self::assertJsonStringEqualsJsonString(MockResponseFactory::CHAT_COMPLETION, $service->serialize($response));
    }
}
