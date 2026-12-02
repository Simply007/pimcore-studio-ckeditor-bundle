<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Tests\Command;

use PHPUnit\Framework\TestCase;
use Simply007\CKEditorStudioBundle\Command\DoctorCommand;
use Simply007\CKEditorStudioBundle\Sanitizer\EditorMarkup;
use Simply007\CKEditorStudioBundle\Sanitizer\SanitizerCheck;
use Simply007\CKEditorStudioBundle\Tests\PimcoreSanitizer;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class DoctorCommandTest extends TestCase
{
    public function testPassesOnPimcoreDefaultsWithTheBundle(): void
    {
        $tester = new CommandTester(new DoctorCommand(new SanitizerCheck(PimcoreSanitizer::config())));

        self::assertSame(Command::SUCCESS, $tester->execute([]));
        self::assertStringContainsString('survives a save', $tester->getDisplay());
    }

    public function testFailsWithTheGapsAndTheReadmeLink(): void
    {
        $tester = new CommandTester(new DoctorCommand(new SanitizerCheck(PimcoreSanitizer::config(['drop_elements' => ['figure']]))));

        self::assertSame(Command::FAILURE, $tester->execute([]));
        $display = $tester->getDisplay();
        self::assertStringContainsString('<figure> is in drop_elements', $display);
        self::assertStringContainsString(EditorMarkup::DOCS_URL, $display);
    }

    public function testWarnsWhenThereIsNoSanitizer(): void
    {
        $tester = new CommandTester(new DoctorCommand(new SanitizerCheck(null)));

        self::assertSame(Command::SUCCESS, $tester->execute([]));
        self::assertStringContainsString('not configured', $tester->getDisplay());
    }
}
