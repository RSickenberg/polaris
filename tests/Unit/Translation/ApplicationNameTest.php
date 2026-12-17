<?php

declare(strict_types=1);

namespace Polaris\Tests\Unit\Translation;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Loader\XliffFileLoader;

/**
 * The name the app shows is the parameter `polaris.app_name`, which an edition replaces: no message and no
 * template writes it out.
 */
#[CoversNothing]
final class ApplicationNameTest extends TestCase
{
    public function testNoMessageWritesTheNameButTheOneAboutTheSource(): void
    {
        $loader = new XliffFileLoader();
        $found = [];

        foreach (glob(\dirname(__DIR__, 3) . '/translations/*.xlf') ?: [] as $file) {
            /** @var array<string, string> $messages */
            $messages = $loader->load($file, 'en')->all('messages');

            foreach ($messages as $key => $text) {
                if (str_contains($text, 'Polaris')) {
                    $found[] = \sprintf('%s: %s', basename($file), $key);
                }
            }
        }

        // The code is Polaris whatever the name of the edition.
        self::assertEqualsCanonicalizing(
            ['tesla.en.xlf: storage.audit.text', 'tesla.fr.xlf: storage.audit.text'],
            $found,
        );
    }

    public function testNoTemplateWritesTheName(): void
    {
        $directory = \dirname(__DIR__, 3) . '/templates';
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
        );
        $found = [];

        /** @var \SplFileInfo $file */
        foreach ($files as $file) {
            // Twig comments are not shown, and `Polaris\...` is a class name.
            $shown = preg_replace('/\{#.*?#\}/s', '', (string) file_get_contents($file->getPathname())) ?? '';

            if (1 === preg_match('/Polaris(?!\\\\)/', $shown)) {
                $found[] = substr($file->getPathname(), \strlen($directory) + 1);
            }
        }

        self::assertSame([], $found);
    }
}
