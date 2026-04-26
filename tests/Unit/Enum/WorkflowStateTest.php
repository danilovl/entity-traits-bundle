<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Enum;

use Danilovl\EntityTraitsBundle\Enum\WorkflowState;
use PHPUnit\Framework\TestCase;

final class WorkflowStateTest extends TestCase
{
    public function testCoreCasesExist(): void
    {
        self::assertSame('draft', WorkflowState::Draft->value);
        self::assertSame('pending', WorkflowState::Pending->value);
        self::assertSame('in_review', WorkflowState::InReview->value);
        self::assertSame('approved', WorkflowState::Approved->value);
        self::assertSame('published', WorkflowState::Published->value);
        self::assertSame('rejected', WorkflowState::Rejected->value);
        self::assertSame('archived', WorkflowState::Archived->value);
        self::assertSame('cancelled', WorkflowState::Cancelled->value);
    }

    public function testCasesAreUnique(): void
    {
        $values = array_map(static fn (WorkflowState $s) => $s->value, WorkflowState::cases());

        self::assertSame($values, array_unique($values));
    }
}
