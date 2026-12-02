<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Sanitizer;

/**
 * One piece of editor markup that Pimcore's wysiwyg sanitizer removes on save.
 */
final class SanitizerGap
{
    /** Listed under `drop_elements`: removed together with its content. */
    public const DROPPED = 'dropped';
    /** Listed under `block_elements`: the element goes, its content stays. */
    public const BLOCKED = 'blocked';
    /** Not on the allow list: removed together with its content. */
    public const NOT_ALLOWED = 'not_allowed';
    /** Allowed, but some attributes the editor writes are removed. */
    public const ATTRIBUTES_REMOVED = 'attributes_removed';

    /**
     * @param list<string> $attributes the removed attributes, for ATTRIBUTES_REMOVED
     */
    public function __construct(
        public readonly string $feature,
        public readonly string $element,
        public readonly string $problem,
        public readonly array $attributes = [],
    ) {
    }

    public function describe(): string
    {
        return match ($this->problem) {
            self::DROPPED => sprintf('<%s> is in drop_elements: removed with its content', $this->element),
            self::BLOCKED => sprintf('<%s> is in block_elements: the element is removed, its text stays', $this->element),
            self::NOT_ALLOWED => sprintf('<%s> is not allowed: removed with its content', $this->element),
            default => sprintf('<%s> loses %s', $this->element, implode(', ', $this->attributes)),
        };
    }

    /**
     * @return array{feature: string, element: string, problem: string, attributes: list<string>, message: string}
     */
    public function toArray(): array
    {
        return [
            'feature' => $this->feature,
            'element' => $this->element,
            'problem' => $this->problem,
            'attributes' => $this->attributes,
            'message' => $this->describe(),
        ];
    }
}
