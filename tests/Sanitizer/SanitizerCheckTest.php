<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Tests\Sanitizer;

use PHPUnit\Framework\TestCase;
use Simply007\CKEditorStudioBundle\Sanitizer\SanitizerCheck;
use Simply007\CKEditorStudioBundle\Sanitizer\SanitizerGap;
use Simply007\CKEditorStudioBundle\Tests\PimcoreSanitizer;

final class SanitizerCheckTest extends TestCase
{
    public function testPimcoreDefaultsWithTheBundleKeepEverything(): void
    {
        self::assertSame([], (new SanitizerCheck(PimcoreSanitizer::config()))->gaps());
    }

    public function testPimcoreDefaultsAloneLoseTablesImagesAndAlignment(): void
    {
        $gaps = $this->describe(new SanitizerCheck(PimcoreSanitizer::config([], false)));

        self::assertContains('Tables: <figure> is not allowed: removed with its content', $gaps);
        self::assertContains('Images (also dropped from Studio trees): <img> loses width, height', $gaps);
        self::assertContains('Alignment: <h2> loses style', $gaps);
    }

    public function testAnApplicationDropElementIsReported(): void
    {
        $gaps = (new SanitizerCheck(PimcoreSanitizer::config(['drop_elements' => ['figure']])))->gaps();

        self::assertNotEmpty($gaps);
        self::assertSame(SanitizerGap::DROPPED, $gaps[0]->problem);
        self::assertSame('figure', $gaps[0]->element);
    }

    public function testAnApplicationBlockElementIsReported(): void
    {
        $gaps = $this->describe(new SanitizerCheck(PimcoreSanitizer::config(['block_elements' => ['blockquote']])));

        self::assertSame(['Block quotes: <blockquote> is in block_elements: the element is removed, its text stays'], $gaps);
    }

    public function testAnApplicationThatNarrowsAnElementIsReported(): void
    {
        $gaps = $this->describe(new SanitizerCheck(PimcoreSanitizer::config(['allow_elements' => ['td' => ['class']]])));

        self::assertSame(['Tables: <td> loses colspan, rowspan'], $gaps);
    }

    public function testNoSanitizerMeansNothingToCheck(): void
    {
        $check = new SanitizerCheck(null);

        self::assertFalse($check->isAvailable());
        self::assertSame([], $check->gaps());
    }

    public function testGapsSerializeForTheAppConfig(): void
    {
        $gap = new SanitizerGap('Tables', 'td', SanitizerGap::ATTRIBUTES_REMOVED, ['colspan']);

        self::assertSame([
            'feature' => 'Tables',
            'element' => 'td',
            'problem' => 'attributes_removed',
            'attributes' => ['colspan'],
            'message' => '<td> loses colspan',
        ], $gap->toArray());
    }

    /**
     * @return list<string>
     */
    private function describe(SanitizerCheck $check): array
    {
        return array_map(static fn (SanitizerGap $gap): string => $gap->feature . ': ' . $gap->describe(), $check->gaps());
    }
}
