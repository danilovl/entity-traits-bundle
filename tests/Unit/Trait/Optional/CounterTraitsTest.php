<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Counter\{
    CommentsCountTrait,
    DownloadsCountTrait,
    LikesCountTrait,
    RatingTrait,
    SharesCountTrait,
    ViewsCountTrait
};
use PHPUnit\Framework\TestCase;

final class CounterTraitsTest extends TestCase
{
    public function testCommentsIncrementDecrement(): void
    {
        $entity = new class() {
            use CommentsCountTrait;
        };
        $entity->setCommentsCount(5);
        $entity->incrementCommentsCount();
        self::assertSame(6, $entity->getCommentsCount());
        $entity->incrementCommentsCount(4);
        self::assertSame(10, $entity->getCommentsCount());
        $entity->decrementCommentsCount(3);
        self::assertSame(7, $entity->getCommentsCount());
    }

    public function testDownloadsIncrement(): void
    {
        $entity = new class() {
            use DownloadsCountTrait;
        };
        $entity->setDownloadsCount(0);
        $entity->incrementDownloadsCount();
        self::assertSame(1, $entity->getDownloadsCount());
    }

    public function testLikesIncrement(): void
    {
        $entity = new class() {
            use LikesCountTrait;
        };
        $entity->setLikesCount(10);
        $entity->incrementLikesCount(5);
        self::assertSame(15, $entity->getLikesCount());
    }

    public function testSharesIncrement(): void
    {
        $entity = new class() {
            use SharesCountTrait;
        };
        $entity->setSharesCount(0);
        $entity->incrementSharesCount();
        self::assertSame(1, $entity->getSharesCount());
    }

    public function testViewsIncrement(): void
    {
        $entity = new class() {
            use ViewsCountTrait;
        };
        $entity->setViewsCount(100);
        $entity->incrementViewsCount();
        self::assertSame(101, $entity->getViewsCount());
        $entity->decrementViewsCount(50);
        self::assertSame(51, $entity->getViewsCount());
    }

    public function testRating(): void
    {
        $entity = new class() {
            use RatingTrait;
        };
        $entity->setRating(4.5);
        $entity->setRatingCount(10);

        self::assertSame(4.5, $entity->getRating());
        self::assertSame(10, $entity->getRatingCount());
        self::assertSame(4.5, $entity->getAverageRating());
    }

    public function testRatingNoCountReturnsNull(): void
    {
        $entity = new class() {
            use RatingTrait;
        };
        $entity->setRating(4.5);
        $entity->setRatingCount(0);

        self::assertNull($entity->getAverageRating());
    }
}
