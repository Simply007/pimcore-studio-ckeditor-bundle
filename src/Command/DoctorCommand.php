<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle\Command;

use Simply007\CKEditorStudioBundle\Sanitizer\EditorMarkup;
use Simply007\CKEditorStudioBundle\Sanitizer\SanitizerCheck;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Checks the installation for configuration that clashes with the editor.
 * Exit code 0: nothing found; 1: something the editor writes is removed on save.
 */
#[AsCommand(
    name: 'ckeditor-studio:doctor',
    description: 'Checks that Pimcore keeps the HTML CKEditor writes (wysiwyg sanitizer)'
)]
final class DoctorCommand extends Command
{
    public function __construct(
        private readonly SanitizerCheck $sanitizerCheck,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('CKEditor Studio bundle');

        $io->section('Wysiwyg sanitizer (pimcore.wysiwyg_sanitizer)');
        if (!$this->sanitizerCheck->isAvailable()) {
            $io->warning('Pimcore\'s wysiwyg sanitizer is not configured, nothing to check.');

            return Command::SUCCESS;
        }

        $gaps = $this->sanitizerCheck->gaps();
        if ($gaps === []) {
            $io->success('Every element and attribute the editor writes survives a save.');

            return Command::SUCCESS;
        }

        $io->table(
            ['Feature', 'What a save removes'],
            array_map(static fn ($gap): array => [$gap->feature, $gap->describe()], $gaps)
        );
        $io->error(sprintf(
            '%d problem(s): this content is lost when a wysiwyg field or editable is saved. '
            . 'Usually an application config under framework.html_sanitizer.sanitizers.pimcore.wysiwyg_sanitizer '
            . '(drop_elements, block_elements, allow_elements) overrides what the editor needs.',
            count($gaps)
        ));
        $io->text([
            'How to fix it: ' . EditorMarkup::DOCS_URL,
            'Inspect the merged config: bin/console debug:config framework html_sanitizer',
        ]);

        return Command::FAILURE;
    }
}
