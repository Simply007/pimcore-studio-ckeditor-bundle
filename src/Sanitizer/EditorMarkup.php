<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Sanitizer;

/**
 * The HTML the editor writes, per feature, as it must survive Pimcore's wysiwyg
 * sanitizer. Keep it in sync with the plugin list in
 * `assets/studio/js/src/modules/ckeditor-editor/editor.tsx`.
 *
 * Every plugin of the build is loaded whatever the toolbar shows (content can
 * also arrive by paste or by a drop from Studio's trees), so every feature is
 * checked. Source editing and the General HTML Support "keep any element" rule
 * have no fixed markup and are not checked.
 */
final class EditorMarkup
{
    /**
     * Feature label => element => attributes the element needs.
     *
     * @var array<string, array<string, list<string>>>
     */
    public const FEATURES = [
        'Paragraphs' => ['p' => []],
        'Headings' => ['h2' => [], 'h3' => [], 'h4' => []],
        'Bold, italic, underline' => ['strong' => [], 'i' => [], 'u' => []],
        'Alignment' => ['p' => ['style'], 'h2' => ['style'], 'h3' => ['style'], 'h4' => ['style']],
        'Lists' => ['ul' => [], 'ol' => [], 'li' => []],
        'Block quotes' => ['blockquote' => []],
        'Links (also dropped from Studio trees)' => ['a' => ['href', 'pimcore_id', 'pimcore_type']],
        'Tables' => [
            'figure' => ['class'],
            'table' => [],
            'thead' => [],
            'tbody' => [],
            'tr' => [],
            'th' => ['colspan', 'rowspan'],
            'td' => ['colspan', 'rowspan'],
        ],
        'Images (also dropped from Studio trees)' => [
            'figure' => ['class', 'style'],
            'img' => ['src', 'alt', 'class', 'style', 'width', 'height', 'pimcore_id', 'pimcore_type'],
        ],
    ];

    /** README section that explains the sanitizer and how to extend it. */
    public const DOCS_URL = 'https://github.com/Simply007/pimcore-studio-ckeditor-bundle#good-to-know-before-you-switch';
}
