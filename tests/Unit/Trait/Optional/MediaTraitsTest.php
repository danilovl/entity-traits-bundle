<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Media\{
    FileTrait,
    ImageTrait,
    ThumbnailTrait,
    VideoTrait
};
use PHPUnit\Framework\TestCase;

final class MediaTraitsTest extends TestCase
{
    public function testImage(): void
    {
        $entity = new class() {
            use ImageTrait;
        };
        $entity->setImage('image.jpg');
        $entity->setImageAlt('alt');

        self::assertSame('image.jpg', $entity->getImage());
        self::assertSame('alt', $entity->getImageAlt());
    }

    public function testThumbnail(): void
    {
        $entity = new class() {
            use ThumbnailTrait;
        };
        $entity->setThumbnail('thumb.png');

        self::assertSame('thumb.png', $entity->getThumbnail());
    }

    public function testFile(): void
    {
        $entity = new class() {
            use FileTrait;
        };
        $entity->setFile('doc.pdf');
        $entity->setFileSize(1_024);
        $entity->setMimeType('application/pdf');

        self::assertSame('doc.pdf', $entity->getFile());
        self::assertSame(1_024, $entity->getFileSize());
        self::assertSame('application/pdf', $entity->getMimeType());
    }

    public function testVideo(): void
    {
        $entity = new class() {
            use VideoTrait;
        };
        $entity->setVideoUrl('https://youtu.be/abc');
        $entity->setVideoProvider('youtube');

        self::assertSame('https://youtu.be/abc', $entity->getVideoUrl());
        self::assertSame('youtube', $entity->getVideoProvider());
    }
}
