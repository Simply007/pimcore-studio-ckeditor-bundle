<?php
declare(strict_types=1);

/**
 * CKEditor integration bundle for Pimcore Studio.
 *
 * Conference demo (Pimcore Community Dev Days 2026), modeled architecturally
 * on pimcore/quill-bundle. Licensed GPL-2.0-or-later.
 */

namespace Simply007\CKEditorStudioBundle;

use Simply007\CKEditorStudioBundle\DependencyInjection\CKEditorStudioExtension;
use Simply007\CKEditorStudioBundle\DependencyInjection\Compiler\WysiwygSanitizerPass;
use Pimcore\Extension\Bundle\AbstractPimcoreBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

class CKEditorStudioBundle extends AbstractPimcoreBundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        // Pimcore's wysiwyg sanitizer drops tables, images and code CKEditor writes.
        $container->addCompilerPass(new WysiwygSanitizerPass());
    }

    public function getContainerExtension(): ExtensionInterface
    {
        return new CKEditorStudioExtension();
    }

    public function getPath(): string
    {
        return dirname(__DIR__);
    }
}
