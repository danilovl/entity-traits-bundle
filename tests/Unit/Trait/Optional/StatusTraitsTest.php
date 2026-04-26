<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Status\{
    ActiveTrait,
    EnabledTrait,
    FeaturedTrait,
    PinnedTrait,
    PublicTrait,
    VerifiedTrait,
    VisibleTrait,
    WorkflowTrait
};
use PHPUnit\Framework\TestCase;

final class StatusTraitsTest extends TestCase
{
    public function testActiveToggle(): void
    {
        $entity = new class() {
            use ActiveTrait;
        };
        $entity->setActive(false);
        self::assertFalse($entity->isActive());
        $entity->toggleActive();
        self::assertTrue($entity->isActive());
        $entity->toggleActive();
        self::assertFalse($entity->isActive());
    }

    public function testEnabledToggle(): void
    {
        $entity = new class() {
            use EnabledTrait;
        };
        $entity->setEnabled(true);
        $entity->toggleEnabled();
        self::assertFalse($entity->isEnabled());
    }

    public function testFeaturedToggle(): void
    {
        $entity = new class() {
            use FeaturedTrait;
        };
        $entity->setFeatured(false);
        $entity->toggleFeatured();
        self::assertTrue($entity->isFeatured());
    }

    public function testPinnedToggle(): void
    {
        $entity = new class() {
            use PinnedTrait;
        };
        $entity->setPinned(false);
        $entity->togglePinned();
        self::assertTrue($entity->isPinned());
    }

    public function testPublicToggle(): void
    {
        $entity = new class() {
            use PublicTrait;
        };
        $entity->setPublic(false);
        $entity->togglePublic();
        self::assertTrue($entity->isPublic());
    }

    public function testVerifiedToggle(): void
    {
        $entity = new class() {
            use VerifiedTrait;
        };
        $entity->setVerified(false);
        $entity->toggleVerified();
        self::assertTrue($entity->isVerified());
    }

    public function testVisibleToggle(): void
    {
        $entity = new class() {
            use VisibleTrait;
        };
        $entity->setVisible(true);
        $entity->toggleVisible();
        self::assertFalse($entity->isVisible());
    }

    public function testWorkflowState(): void
    {
        $entity = new class() {
            use WorkflowTrait;
        };
        $entity->setWorkflowState('draft');
        self::assertSame('draft', $entity->getWorkflowState());
    }
}
