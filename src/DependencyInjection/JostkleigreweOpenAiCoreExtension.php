<?php
declare(strict_types = 1);

namespace Jostkleigrewe\OpenAiCoreBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

/**
 * Class Jostkleigrewe
 * 
 * @package   Jostkleigrewe\AlexaCoreBundle\DependencyInjection
 * @author    Sven Jostkleigrewe <sven@jostkleigrewe.com>
 * @copyright 2021 Sven Jostkleigrewe
 */
class JostkleigreweOpenAiCoreExtension extends Extension implements ExtensionInterface
{

    /**
     * Responds to the migrations configuration parameter.
     *
     * @param  array            $configs
     * @param  ContainerBuilder $container
     * @throws \Exception
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();

        $config = $this->processConfiguration($configuration, $configs);

        foreach ($config as $key => $value) {
            $container->setParameter($this->getAlias().'.'.$key, $value);
        }

        $locator = new FileLocator(__DIR__ . '/../../config/');
        $loader  = new YamlFileLoader($container, $locator);

        $loader->load('services.yaml');
    }

    /**
     * @return string
     */
    public function getAlias(): string
    {
        return 'jostkleigrewe_open_ai_core';
    }
}
