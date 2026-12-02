<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Tests\DependencyInjection\Compiler;

use PHPUnit\Framework\TestCase;
use Simply007\CKEditorStudioBundle\DependencyInjection\Compiler\WysiwygSanitizerPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Builds `pimcore.wysiwyg_sanitizer` from Pimcore's real default config
 * (fixture: `tests/fixtures/pimcore-wysiwyg-sanitizer.php`) the way FrameworkBundle
 * does, and feeds it CKEditor markup.
 */
final class WysiwygSanitizerPassTest extends TestCase
{
    private const TABLE = '<figure class="table"><table><tbody><tr><td>cell</td></tr></tbody></table></figure>';
    private const IMAGE = '<figure class="image image_resized" style="width:50%;"><img src="/a.jpg" alt="x" width="800" height="600" pimcore_id="5" pimcore_type="asset"><figcaption>Caption</figcaption></figure>';
    private const CODE = '<pre><code class="language-php">echo 1;</code></pre><p>use <code>x</code></p>';

    public function testWithoutThePassPimcoreDropsCKEditorMarkup(): void
    {
        $sanitizer = $this->sanitizer([], false);

        self::assertSame('', $sanitizer->sanitize(self::TABLE));
        self::assertSame('', $sanitizer->sanitize(self::IMAGE));
        self::assertSame('<p>use </p>', $sanitizer->sanitize(self::CODE));
    }

    public function testTablesSurvive(): void
    {
        self::assertSame(self::TABLE, $this->sanitizer()->sanitize(self::TABLE));
    }

    public function testBlockImagesKeepFigureCaptionSizeAndReference(): void
    {
        $out = $this->sanitizer()->sanitize(self::IMAGE);

        self::assertStringContainsString('<figure class="image image_resized" style="width:50%;">', $out);
        self::assertStringContainsString('width="800"', $out);
        self::assertStringContainsString('height="600"', $out);
        self::assertStringContainsString('pimcore_id="5"', $out);
        self::assertStringContainsString('pimcore_type="asset"', $out);
        self::assertStringContainsString('<figcaption>Caption</figcaption>', $out);
    }

    public function testCodeSurvives(): void
    {
        self::assertSame(self::CODE, $this->sanitizer()->sanitize(self::CODE));
    }

    public function testAlignedHeadingsKeepTheirAlignment(): void
    {
        $html = '<h2 style="text-align:center;">Title</h2>';

        self::assertSame('<h2>Title</h2>', $this->sanitizer([], false)->sanitize($html));
        self::assertSame($html, $this->sanitizer()->sanitize($html));
    }

    public function testScriptsAreStillDropped(): void
    {
        self::assertSame('<p>ok</p>', $this->sanitizer()->sanitize('<p>ok</p><script>alert(1)</script>'));
    }

    public function testImgAttributesFromTheApplicationAreKept(): void
    {
        $out = $this->sanitizer(['allow_elements' => ['img' => ['class', 'id', 'alt', 'style', 'src', 'loading']]])
            ->sanitize('<img src="/a.jpg" loading="lazy" width="10" height="20">');

        self::assertStringContainsString('loading="lazy"', $out);
        self::assertStringContainsString('width="10"', $out);
    }

    public function testTheApplicationCanStillDropAnElement(): void
    {
        self::assertSame('', $this->sanitizer(['drop_elements' => ['figure']])->sanitize(self::TABLE));
    }

    public function testAnElementAllowedWithEveryAttributeStaysThatWay(): void
    {
        $calls = WysiwygSanitizerPass::extendCalls([['allowElement', ['img', '*'], true]]);

        self::assertSame(['img', '*'], $calls[0][1]);
    }

    public function testNoSanitizerConfiguredIsANoOp(): void
    {
        $container = new ContainerBuilder();
        (new WysiwygSanitizerPass())->process($container);

        self::assertFalse($container->hasDefinition(WysiwygSanitizerPass::CONFIG_SERVICE_ID));
    }

    /**
     * @param array{allow_elements?: array<string, list<string>>, drop_elements?: list<string>} $appConfig
     */
    private function sanitizer(array $appConfig = [], bool $withPass = true): HtmlSanitizer
    {
        /** @var array{allow_attributes: array<string, string>, allow_elements: array<string, list<string>|string>} $pimcore */
        $pimcore = require __DIR__ . '/../../fixtures/pimcore-wysiwyg-sanitizer.php';
        $allowElements = array_merge($pimcore['allow_elements'], $appConfig['allow_elements'] ?? []);

        // Same call order as FrameworkExtension::registerHtmlSanitizerConfiguration().
        $container = new ContainerBuilder();
        $definition = $container->register(WysiwygSanitizerPass::CONFIG_SERVICE_ID, HtmlSanitizerConfig::class)->setPublic(true);
        foreach ($allowElements as $element => $attributes) {
            $definition->addMethodCall('allowElement', [$element, $attributes], true);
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

        return new HtmlSanitizer($config);
    }
}
