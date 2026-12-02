<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Sanitizer;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Compares the effective `pimcore.wysiwyg_sanitizer` configuration (Pimcore's
 * defaults, this bundle's additions and the application's own
 * `framework.html_sanitizer` config, all merged) with the markup the editor
 * writes, and lists what a save would lose.
 *
 * Used by `bin/console ckeditor-studio:doctor` and by the Studio app config,
 * which shows the gaps to admins above the editor.
 */
final class SanitizerCheck
{
    public function __construct(
        private readonly ?HtmlSanitizerConfig $config,
    ) {
    }

    /** False when Pimcore's wysiwyg sanitizer is not configured at all. */
    public function isAvailable(): bool
    {
        return $this->config !== null;
    }

    /**
     * @return list<SanitizerGap>
     */
    public function gaps(): array
    {
        if ($this->config === null) {
            return [];
        }

        $allowed = $this->config->getAllowedElements();
        $blocked = $this->config->getBlockedElements();
        $dropped = $this->config->getDroppedElements();

        $gaps = [];
        foreach (EditorMarkup::FEATURES as $feature => $elements) {
            foreach ($elements as $element => $attributes) {
                if (isset($dropped[$element])) {
                    $gaps[] = new SanitizerGap($feature, $element, SanitizerGap::DROPPED);
                    continue;
                }
                if (isset($blocked[$element])) {
                    $gaps[] = new SanitizerGap($feature, $element, SanitizerGap::BLOCKED);
                    continue;
                }
                if (!isset($allowed[$element])) {
                    $gaps[] = new SanitizerGap($feature, $element, SanitizerGap::NOT_ALLOWED);
                    continue;
                }

                $missing = array_values(array_filter(
                    $attributes,
                    static fn (string $attribute): bool => !isset($allowed[$element][$attribute])
                ));
                if ($missing !== []) {
                    $gaps[] = new SanitizerGap($feature, $element, SanitizerGap::ATTRIBUTES_REMOVED, $missing);
                }
            }
        }

        return $gaps;
    }
}
