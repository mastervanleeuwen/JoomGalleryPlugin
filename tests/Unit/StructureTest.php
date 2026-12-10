<?php

namespace Joomgallery\Plugin\Content\Joomgallery\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Checks the Joomla 5/6 extension structure, the manifest and the language files.
 */
final class StructureTest extends TestCase
{
    private const ROOT = __DIR__ . '/../..';
    private const NAMESPACE = 'Joomgallery\Plugin\Content\Joomgallery';

    private function manifest(): \SimpleXMLElement
    {
        return simplexml_load_file(self::ROOT . '/joomgallery.xml');
    }

    private function ini(string $tag, string $file): array
    {
        $strings = parse_ini_file(self::ROOT . '/language/' . $tag . '/plg_content_joomgallery.' . $file, false, INI_SCANNER_RAW);
        $this->assertNotFalse($strings);

        return $strings;
    }

    public function testManifestUsesNamespaceAndServiceProvider(): void
    {
        $manifest = $this->manifest();

        $this->assertSame('plugin', (string) $manifest['type']);
        $this->assertSame('content', (string) $manifest['group']);
        $this->assertSame('upgrade', (string) $manifest['method']);
        $this->assertSame(self::NAMESPACE, (string) $manifest->namespace);
        $this->assertSame('src', (string) $manifest->namespace['path']);
        $this->assertSame('services', (string) $manifest->files->xpath('folder[@plugin="joomgallery"]')[0]);
        $this->assertSame([], $manifest->files->xpath('filename[@plugin]'), 'no legacy entry file');
        $this->assertFileDoesNotExist(self::ROOT . '/joomgallery.php');

        $provider = file_get_contents(self::ROOT . '/services/provider.php');
        $this->assertStringContainsString('use ' . self::NAMESPACE . '\Extension\JoomGalleryPlugin;', $provider);
        $this->assertFileExists(self::ROOT . '/src/Extension/JoomGalleryPlugin.php');
    }

    public function testManifestUsesLanguageKeys(): void
    {
        $manifest = $this->manifest();

        $this->assertSame('PLG_CONTENT_JOOMGALLERY', (string) $manifest->name, 'the name is a language key, not a fixed text');
        $this->assertSame('PLG_CONTENT_JOOMGALLERY_DESC', (string) $manifest->description);

        foreach (['en-GB', 'nl-NL'] as $tag) {
            $sys = $this->ini($tag, 'sys.ini');
            $this->assertArrayHasKey('PLG_CONTENT_JOOMGALLERY', $sys);
            $this->assertArrayHasKey('PLG_CONTENT_JOOMGALLERY_DESC', $sys);
            $this->assertStringStartsWith('Content - ', $sys['PLG_CONTENT_JOOMGALLERY'], 'named like the other content plugins');
        }
    }

    public function testEveryLanguageFileInTheManifestExists(): void
    {
        $files = array_map('strval', $this->manifest()->xpath('languages/language'));
        $this->assertCount(4, $files);

        foreach ($files as $file) {
            $this->assertFileExists(self::ROOT . '/' . $file);
        }
    }

    public function testEveryLanguageKeyExistsInAllLanguages(): void
    {
        $code = file_get_contents(self::ROOT . '/joomgallery.xml');

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . '/src', \FilesystemIterator::SKIP_DOTS)) as $file) {
            $code .= file_get_contents($file->getPathname());
        }

        preg_match_all('/\bPLG_(?:JGAL|JGALLERY)_[A-Z0-9_]+/', $code, $keys);
        $this->assertNotEmpty($keys[0]);

        $english = $this->ini('en-GB', 'ini');

        foreach (array_unique($keys[0]) as $key) {
            $this->assertArrayHasKey($key, $english, $key . ' is missing in en-GB');
        }

        $this->assertSame(array_keys($english), array_keys($this->ini('nl-NL', 'ini')), 'nl-NL has the same keys as en-GB');
        $this->assertSame(array_keys($this->ini('en-GB', 'sys.ini')), array_keys($this->ini('nl-NL', 'sys.ini')));
    }

    public function testNoOldOrDeprecatedApi(): void
    {
        $code = '';

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT, \FilesystemIterator::SKIP_DOTS)) as $file) {
            $path = str_replace('\\', '/', $file->getPathname());

            if ($file->getExtension() === 'php' && preg_match('#/(src|services)/#', $path)) {
                $code .= file_get_contents($path);
            }
        }

        $old = [
            'J3 class names'  => '/\bJ(Factory|Plugin|PluginHelper|Text|Uri|Session|Object|Registry)\b/',
            'CMSObject'       => '/\bCMSObject\b/',
            'Factory::getDbo' => '/getDbo\(/',
            'getQuery(true)'  => '/getQuery\(\s*true\s*\)/',
        ];

        foreach ($old as $name => $pattern) {
            $this->assertDoesNotMatchRegularExpression($pattern, $code, $name . ' is old or deprecated');
        }
    }

    public function testUpdateServerAndChangelogPointToMain(): void
    {
        $manifest = file_get_contents(self::ROOT . '/joomgallery.xml');

        $this->assertStringContainsString('/main/changelog.xml', $manifest);
        $this->assertStringContainsString('/main/updates.xml', $manifest);
    }
}
