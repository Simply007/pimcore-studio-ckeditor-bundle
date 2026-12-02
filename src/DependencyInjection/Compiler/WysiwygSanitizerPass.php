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
 * - `style` on `h2` to `h4`: Alignment writes `text-align` there (Pimcore allows
 *   only `class` and `id` on headings), so aligned headings lost their alignment.
 *
 * The pass only adds. It works on the `allowElement()` calls FrameworkBundle
 * registered from the merged config:
 *
 * - An element that is already allowed keeps its attributes, and gets ours on top
 *   (the call is updated in place). An element allowed with every attribute
 *   (`'*'`) stays that way.
 * - A missing element gets a new call right after the last `allowElement()`, so
 *   everything configured after it still applies: `block_elements`,
 *   `drop_elements` and `allow_attributes` (Pimcore allows `pimcore_id` /
 *   `pimcore_type` on every element that way).
 *
 * So the application's own `framework.html_sanitizer` config still wins: to keep
 * an element out, list it under `drop_elements` or `block_elements`.
 *
 * Not a YAML file in `config/pimcore/`: Pimcore's core config loads after bundle
 * config, so a bundle entry for `img` would be replaced by Pimcore's.
 */
final class WysiwygSanitizerPass implements CompilerPassInterface
{
    public const CONFIG_SERVICE_ID = 'html_sanitizer.config.pimcore.wysiwyg_sanitizer';

    /**
     * Elements and attributes CKEditor writes that Pimcore's list lacks.
     *
     * @var array<string, list<string>>
     */
    public const ALLOW_ELEMENTS = [
        'figure' => ['class', 'style', 'id'],
        'figcaption' => ['class', 'id'],
        'pre' => ['class', 'spellcheck'],
        'code' => ['class'],
        'img' => ['width', 'height'],
        'h2' => ['style'],
        'h3' => ['style'],
        'h4' => ['style'],
    ];

    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition(self::CONFIG_SERVICE_ID)) {
            return;
        }

        $definition = $container->getDefinition(self::CONFIG_SERVICE_ID);
        $definition->setMethodCalls(self::extendCalls($definition->getMethodCalls()));
    }

    /**
     * @param list<array{0: string, 1?: array<int|string, mixed>, 2?: bool}> $calls
     *
     * @return list<array{0: string, 1?: array<int|string, mixed>, 2?: bool}>
     */
    public static function extendCalls(array $calls): array
    {
        $insertAfter = -1;
        foreach ($calls as $index => $call) {
            if ('allowElement' === $call[0] || 'allowSafeElements' === $call[0] || 'allowStaticElements' === $call[0]) {
                $insertAfter = $index;
            }
        }

        $missing = [];
        foreach (self::ALLOW_ELEMENTS as $element => $attributes) {
            $last = null;
            foreach ($calls as $index => $call) {
                if ('allowElement' === $call[0] && ($call[1][0] ?? null) === $element) {
                    $last = $index;
                }
            }

            if (null === $last) {
                $missing[] = ['allowElement', [$element, $attributes], true];
                continue;
            }

            $existing = $calls[$last][1][1] ?? [];
            if ('*' === $existing) {
                continue;
            }
            $calls[$last][1][1] = array_values(array_unique([...(array) $existing, ...$attributes]));
        }

        array_splice($calls, $insertAfter + 1, 0, $missing);

        return array_values($calls);
    }
}
