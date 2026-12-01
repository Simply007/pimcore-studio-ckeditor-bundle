<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Lets Pimcore's wysiwyg sanitizer keep the markup CKEditor writes.
 *
 * Pimcore sanitizes every wysiwyg field and editable on save with
 * `pimcore.wysiwyg_sanitizer` (symfony/html-sanitizer). Its allow list was made
 * for Quill, and the sanitizer drops an element it does not allow together with
 * its content, without an error:
 *
 * - `figure` / `figcaption`: CKEditor wraps every table (`figure.table`) and every
 *   block image (`figure.image`, resized with a width style) in a figure, so tables
 *   and images vanished on save.
 * - `pre` / `code`: code blocks and inline code (Source editing, General HTML
 *   Support) lost their text.
 * - `width` / `height` on `img`: CKEditor writes the intrinsic size to avoid
 *   layout shift.
 *
 * The pass appends `allowElement()` calls to the sanitizer config service. Calls
 * run in order and a later call for an element replaces the earlier attribute
 * list, so this works whatever order the YAML config was merged in (Pimcore's
 * core config loads after bundle config, so a bundle YAML entry for `img` would
 * lose). Every other allowed element stays as Pimcore and the application set it.
 */
final class WysiwygSanitizerPass implements CompilerPassInterface
{
    public const CONFIG_SERVICE_ID = 'html_sanitizer.config.pimcore.wysiwyg_sanitizer';

    /**
     * Elements CKEditor writes that Pimcore's list lacks. `img` repeats Pimcore's
     * attributes in full, because an allowElement() call replaces the list. That
     * includes `pimcore_id` / `pimcore_type`: Pimcore allows them on every element
     * through allowAttribute(), which a later allowElement() for `img` overrides,
     * and without them an asset image loses its reference.
     *
     * @var array<string, list<string>>
     */
    public const ALLOW_ELEMENTS = [
        'figure' => ['class', 'style', 'id'],
        'figcaption' => ['class', 'id'],
        'pre' => ['class', 'spellcheck'],
        'code' => ['class'],
        'img' => ['class', 'id', 'alt', 'style', 'src', 'width', 'height', 'pimcore_id', 'pimcore_type'],
    ];

    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition(self::CONFIG_SERVICE_ID)) {
            return;
        }

        $definition = $container->getDefinition(self::CONFIG_SERVICE_ID);
        foreach (self::ALLOW_ELEMENTS as $element => $attributes) {
            $definition->addMethodCall('allowElement', [$element, $attributes], true);
        }
    }
}
