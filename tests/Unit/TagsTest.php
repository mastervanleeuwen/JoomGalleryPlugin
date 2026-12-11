<?php

namespace Joomgallery\Plugin\Content\Joomgallery\Tests\Unit;

use Joomgallery\Plugin\Content\Joomgallery\Extension\JoomGalleryPlugin;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\TestApplication;
use Joomla\Event\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the {joomgallery:ID ...} and {joomgallerycat:ID ...} tags.
 */
final class TagsTest extends TestCase
{
    protected function setUp(): void
    {
        Factory::$application = new TestApplication();
        ComponentHelper::$enabled = true;
    }

    private function render(string $text, array $params = []): string
    {
        $plugin = new JoomGalleryPlugin(['params' => $params]);
        $plugin->setApplication(Factory::$application);

        $article = (object) ['text' => $text];
        $plugin->replaceJGtags(new Event('onContentPrepare', ['com_content.article', $article, null, 0]));

        return $article->text;
    }

    public static function optionsProvider(): array
    {
        return [
            'empty'                   => ['', []],
            'one option'              => ['type=thumbnail', ['type' => 'thumbnail']],
            'spaces'                  => [' type=thumbnail align=right', ['type' => 'thumbnail', 'align' => 'right']],
            'pipes'                   => ['type=thumbnail|align=right', ['type' => 'thumbnail', 'align' => 'right']],
            'spaces and pipes'        => ['type=thumbnail | align=right|float=0', ['type' => 'thumbnail', 'align' => 'right', 'float' => '0']],
            'flag without value'      => ['caption nolink', ['caption' => '1', 'nolink' => '1']],
            'quotes are removed'      => ['type="thumbnail"', ['type' => 'thumbnail']],
            'keys are lower case'     => ['Type=Thumbnail', ['type' => 'Thumbnail']],
            'html space'              => ['type=thumbnail&nbsp;align=left', ['type' => 'thumbnail', 'align' => 'left']],
        ];
    }

    #[DataProvider('optionsProvider')]
    public function testParseOptions(string $raw, array $expected): void
    {
        $this->assertSame($expected, JoomGalleryPlugin::parseOptions($raw));
    }

    public function testTextWithoutTagsIsLeftAlone(): void
    {
        $text = '<p>Gewoon tekst met {andere} accolades.</p>';
        $this->assertSame($text, $this->render($text));
    }

    public function testTagsAreOnlyReplacedOnTheSite(): void
    {
        Factory::$application->client = 'administrator';
        $this->assertSame('{joomgallery:1}', $this->render('{joomgallery:1}'));
    }

    public function testImageWithoutOptionsIsDetailAndLinked(): void
    {
        $out = $this->render('{joomgallery:1}');
        $this->assertStringContainsString('src="/img/1/detail.jpg"', $out);
        $this->assertStringContainsString('<a href="/route/image/1">', $out);
        $this->assertStringContainsString('joom-image text-center', $out);
        $this->assertStringNotContainsString('{joomgallery', $out);
    }

    #[DataProvider('typeProvider')]
    public function testImageType(string $option, string $expectedType): void
    {
        $this->assertStringContainsString('/img/1/' . $expectedType . '.jpg', $this->render('{joomgallery:1 ' . $option . '}'));
    }

    public static function typeProvider(): array
    {
        return [
            'thumbnail'         => ['type=thumbnail', 'thumbnail'],
            'thumb'             => ['type=thumb', 'thumbnail'],
            'original'          => ['type=original', 'original'],
            'orig'              => ['type=orig', 'original'],
            'image is detail'   => ['type=image', 'detail'],
            'img is detail'     => ['type=img', 'detail'],
            'detail'            => ['type=detail', 'detail'],
        ];
    }

    public function testSeveralOptionsSeparatedBySpaces(): void
    {
        $out = $this->render('{joomgallery:1 type=thumbnail align=right}');
        $this->assertStringContainsString('/img/1/thumbnail.jpg', $out);
        $this->assertStringContainsString('float-end', $out);
    }

    public function testSeveralOptionsSeparatedByPipes(): void
    {
        $out = $this->render('{joomgallery:2 type=thumbnail|align=left}');
        $this->assertStringContainsString('/img/2/thumbnail.jpg', $out);
        $this->assertStringContainsString('float-start', $out);
    }

    public function testAlignWithoutFloat(): void
    {
        $out = $this->render('{joomgallery:1 align=right float=0}');
        $this->assertStringContainsString('text-end', $out);
        $this->assertStringNotContainsString('float-end', $out);
    }

    public function testNotLinked(): void
    {
        $this->assertStringNotContainsString('<a ', $this->render('{joomgallery:1 linked=0}'));
        $this->assertStringNotContainsString('<a ', $this->render('{joomgallery:1 nolink}'));
    }

    public function testCaption(): void
    {
        $this->assertStringContainsString('<figcaption class="figure-caption center">First</figcaption>', $this->render('{joomgallery:1 caption}'));
        $this->assertStringNotContainsString('figcaption', $this->render('{joomgallery:1}'));
    }

    public function testAltTextIsTheTitle(): void
    {
        $this->assertStringContainsString('alt="Second"', $this->render('{joomgallery:2}'));
    }

    public function testUnknownImageShowsAMessage(): void
    {
        $out = $this->render('{joomgallery:99}');
        $this->assertStringContainsString('not enough rights', $out);
        $this->assertStringNotContainsString('{joomgallery', $out);
    }

    public function testSeveralTagsInOneText(): void
    {
        $out = $this->render('<p>{joomgallery:1 type=thumbnail}</p><p>{joomgallery:2 type=original}</p>');
        $this->assertStringContainsString('/img/1/thumbnail.jpg', $out);
        $this->assertStringContainsString('/img/2/original.jpg', $out);
    }

    public function testLegacyTagsNeedTheSetting(): void
    {
        $this->assertStringContainsString('{joomplu:1', $this->render('x {joomplu:1 type=thumb} {joomgallery:2}'));
        $out = $this->render('{joomplu:1 type=thumb}', ['accept_legacy_tags' => 1]);
        $this->assertStringContainsString('/img/1/thumbnail.jpg', $out);
    }

    public function testLinks(): void
    {
        $out = $this->render('<a href="joomgallery:1 type=thumb">x</a> <a href="joomgallerycat:3">y</a>');
        $this->assertStringContainsString('href="/route/thumbnail/1"', $out);
        $this->assertStringContainsString('href="/route/category/3"', $out);
    }

    public function testMissingJoomGalleryShowsAMessage(): void
    {
        ComponentHelper::$enabled = false;
        $out = $this->render('{joomgallery:1}');
        $this->assertStringContainsString('JoomGallery is not installed.', $out);
    }

    private static function images(): array
    {
        return [
            (object) ['id' => 1, 'title' => 'img10', 'date' => '2024-03-01', 'hits' => 5, 'ordering' => 3],
            (object) ['id' => 2, 'title' => 'Img2', 'date' => '2024-01-01', 'hits' => 50, 'ordering' => 1],
            (object) ['id' => 3, 'title' => 'img1', 'date' => '2024-02-01', 'hits' => 20, 'ordering' => 2],
        ];
    }

    private static function ids(array $images): array
    {
        return array_map(static fn ($i) => \is_array($i) ? $i['id'] : $i->id, $images);
    }

    public static function sortProvider(): array
    {
        return [
            'title is natural, not case sensitive' => ['title', 'asc', [3, 2, 1]],
            'title desc'                           => ['title', 'desc', [1, 2, 3]],
            'date'                                 => ['date', 'asc', [2, 3, 1]],
            'date desc'                            => ['date', 'desc', [1, 3, 2]],
            'hits desc'                            => ['hits', 'desc', [2, 3, 1]],
            'ordering'                             => ['ordering', 'asc', [2, 3, 1]],
            'id desc'                              => ['id', 'DESC', [3, 2, 1]],
            'sort is not case sensitive'           => ['Title', 'asc', [3, 2, 1]],
            'unknown field keeps the order'        => ['nonsense', 'asc', [1, 2, 3]],
        ];
    }

    #[DataProvider('sortProvider')]
    public function testSortImages(string $sort, string $dir, array $expected): void
    {
        $this->assertSame($expected, self::ids(JoomGalleryPlugin::sortImages(self::images(), $sort, $dir)));
    }

    public function testSortImagesAcceptsArrays(): void
    {
        $images = array_map(static fn ($i) => (array) $i, self::images());
        $this->assertSame([3, 2, 1], self::ids(JoomGalleryPlugin::sortImages($images, 'title')));
    }

    public function testTopThenLimit(): void
    {
        // sorted by hits (desc): 2, 3, 1. Top 2 = [2, 3], limit 1 = [2]
        $this->assertSame([2, 3], self::ids(JoomGalleryPlugin::selectImages(self::images(), ['sort' => 'hits', 'dir' => 'desc', 'top' => '2'])));
        $this->assertSame([2], self::ids(JoomGalleryPlugin::selectImages(self::images(), ['sort' => 'hits', 'dir' => 'desc', 'top' => '2', 'limit' => '1'])));
        $this->assertSame([1, 2, 3], self::ids(JoomGalleryPlugin::selectImages(self::images(), [])));
        $this->assertSame([1, 2], self::ids(JoomGalleryPlugin::selectImages(self::images(), ['limit' => '2'])));
    }

    public function testShuffleOnlyPicksFromTheTop(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $ids = self::ids(JoomGalleryPlugin::selectImages(self::images(), ['sort' => 'hits', 'dir' => 'desc', 'top' => '2', 'limit' => '1', 'shuffle' => '1']));
            $this->assertCount(1, $ids);
            $this->assertContains($ids[0], [2, 3], 'image 1 has the fewest hits and is not in the top 2');
        }
    }

    public function testRandomKeepsAllImages(): void
    {
        $ids = self::ids(JoomGalleryPlugin::sortImages(self::images(), 'random'));
        sort($ids);
        $this->assertSame([1, 2, 3], $ids);
    }

    public function testSubscribesToContentPrepare(): void
    {
        $this->assertSame(['onContentPrepare' => 'replaceJGtags'], JoomGalleryPlugin::getSubscribedEvents());
    }
}
