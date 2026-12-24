<?php

declare(strict_types=1);

namespace Jostkleigrewe\OpenAiCoreBundle\Tests;

use Jostkleigrewe\OpenAiCoreBundle\JostkleigreweOpenAiCoreBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel;

/**
 * DE: Kleinste Anwendung mit diesem Bundle; der HTTP-Client antwortet aus dem Speicher.
 * EN: Smallest application using this bundle; the HTTP client answers from memory.
 */
final class TestKernel extends Kernel
{
    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new JostkleigreweOpenAiCoreBundle();
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(static function (ContainerBuilder $container): void {
            $container->loadFromExtension('framework', [
                'secret' => 'test-secret',
                'test' => true,
                'http_method_override' => false,
                'handle_all_throwables' => true,
                'php_errors' => ['log' => false],
                'property_info' => ['with_constructor_extractor' => true],
                'http_client' => [
                    'mock_response_factory' => MockResponseFactory::class,
                    'scoped_clients' => [
                        'open_ai_client' => ['base_uri' => 'https://openai.example'],
                    ],
                ],
            ]);
            $container->loadFromExtension('jostkleigrewe_open_ai_core', ['apikey' => 'test-key']);
            $container->register(MockResponseFactory::class)->setPublic(true);
        });
    }

    /**
     * DE: Nicht das Repo selbst, sonst legt Symfony dort erzeugte Konfigurationsdateien ab.
     * EN: Not the repository itself, otherwise Symfony writes generated config files into it.
     */
    public function getProjectDir(): string
    {
        return \dirname(__DIR__).'/var/test';
    }

    public function getCacheDir(): string
    {
        return $this->getProjectDir().'/cache';
    }

    public function getLogDir(): string
    {
        return $this->getProjectDir().'/log';
    }
}
