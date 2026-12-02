<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Tests;

use Simply007\CKEditorStudioBundle\DependencyInjection\Compiler\WysiwygSanitizerPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Builds `pimcore.wysiwyg_sanitizer` the way FrameworkBundle does
 * (FrameworkExtension::registerHtmlSanitizerConfiguration(), same call order),
 * from Pimcore's real default list (`fixtures/pimcore-wysiwyg-sanitizer.php`)
 * plus optional application config.
 */
final class PimcoreSanitizer
{
    /**
     * @param array{allow_elements?: array<string, list<string>|string>, block_elements?: list<string>, drop_elements?: list<string>} $appConfig
     */
    public static function config(array $appConfig = [], bool $withPass = true): HtmlSanitizerConfig
    {
        /** @var array{allow_attributes: array<string, string>, allow_elements: array<string, list<string>|string>} $pimcore */
        $pimcore = require __DIR__ . '/fixtures/pimcore-wysiwyg-sanitizer.php';
        $allowElements = array_merge($pimcore['allow_elements'], $appConfig['allow_elements'] ?? []);

        $container = new ContainerBuilder();
        $definition = $container->register(WysiwygSanitizerPass::CONFIG_SERVICE_ID, HtmlSanitizerConfig::class)->setPublic(true);
        foreach ($allowElements as $element => $attributes) {
            $definition->addMethodCall('allowElement', [$element, $attributes], true);
        }
        foreach ($appConfig['block_elements'] ?? [] as $element) {
            $definition->addMethodCall('blockElement', [$element], true);
        }
        foreach ($appConfig['drop_elements'] ?? [] as $element) {
            $definition->addMethodCall('dropElement', [$element], true);
        }
        foreach ($pimcore['allow_attributes'] as $attribute => $elements) {
            $definition->addMethodCall('allowAttribute', [$attribute, $elements], true);
        }
        $definition->addMethodCall('allowRelativeLinks', [true], true);
        $definition->addMethodCall('allowRelativeMedias', [true], true);

        if ($withPass) {
            (new WysiwygSanitizerPass())->process($container);
        }
        $container->compile();

        /** @var HtmlSanitizerConfig $config */
        $config = $container->get(WysiwygSanitizerPass::CONFIG_SERVICE_ID);

        return $config;
    }
}
