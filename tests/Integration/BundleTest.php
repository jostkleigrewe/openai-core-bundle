<?php

declare(strict_types=1);

namespace Jostkleigrewe\OpenAiCoreBundle\Tests\Integration;

use Jostkleigrewe\OpenAiCoreBundle\Dto\Client\ChatCompletionsV1Request;
use Jostkleigrewe\OpenAiCoreBundle\Dto\Client\Core\Message;
use Jostkleigrewe\OpenAiCoreBundle\Serializer\OpenAiSerializer;
use Jostkleigrewe\OpenAiCoreBundle\Service\OpenAiSerializerService;
use Jostkleigrewe\OpenAiCoreBundle\Service\OpenAiService;
use Jostkleigrewe\OpenAiCoreBundle\Tests\MockResponseFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Filesystem\Filesystem;

final class BundleTest extends KernelTestCase
{
    public function testKernelBootsAndServicesAreCreatedWithoutDeprecation(): void
    {
        $deprecations = [];
        set_error_handler(static function (int $type, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, \E_DEPRECATED | \E_USER_DEPRECATED);

        try {
            // DE: Ohne Cache, damit der Container wirklich neu gebaut wird. EN: No cache, so the container is really rebuilt.
            (new Filesystem())->remove(self::createKernel()->getCacheDir());
            $container = self::bootKernel()->getContainer();

            self::assertInstanceOf(OpenAiSerializer::class, $container->get(OpenAiSerializer::class));
            self::assertInstanceOf(OpenAiSerializerService::class, $container->get(OpenAiSerializerService::class));
            self::assertSame('test-key', $container->get(OpenAiService::class)->getApikey());
        } finally {
            restore_error_handler();
        }

        self::assertSame([], $deprecations);
    }

    public function testChatRequestUsesTheScopedClient(): void
    {
        $container = self::bootKernel()->getContainer();

        $response = $container->get(OpenAiService::class)->sendChatCompletions(
            new ChatCompletionsV1Request(ChatCompletionsV1Request::MODEL_GPT_4, [new Message(Message::ROLE_USER, 'Hallo')]),
        );

        self::assertSame('chat-1', $response->getId());
        self::assertSame(['https://openai.example/v1/chat/completions'], $container->get(MockResponseFactory::class)->requestedUrls);
    }
}
