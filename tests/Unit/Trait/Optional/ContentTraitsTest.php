<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Content\{
    CodeTrait,
    ContentTrait,
    DescriptionTrait,
    ExcerptTrait,
    NameTrait,
    NotesTrait,
    ReferenceTrait,
    SubtitleTrait,
    TitleTrait
};
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use InvalidArgumentException;
use Generator;

final class ContentTraitsTest extends TestCase
{
    #[DataProvider('provideSetterReturnsSelfAndStoresCases')]
    public function testSetterReturnsSelfAndStores(string $trait, string $setter, string $getter): void
    {
        $obj = new class($trait) {
            public function __construct(string $trait)
            {
                eval('class _' . md5($trait) . ' { use \\' . $trait . '; }');
            }
        };

        // Use anonymous class via eval-free approach: just instantiate one per trait
        $instance = $this->makeUsing($trait);

        self::assertSame($instance, $instance->{$setter}('value'));
        self::assertSame('value', $instance->{$getter}());
    }

    public function testNameDefault(): void
    {
        $entity = new class() {
            use NameTrait;
        };
        self::assertNull($entity->getName());
    }

    /**
     * @return Generator<array-key, array{string, string, string}>
     */
    public static function provideSetterReturnsSelfAndStoresCases(): Generator
    {
        yield [CodeTrait::class, 'setCode', 'getCode'];
        yield [ContentTrait::class, 'setContent', 'getContent'];
        yield [DescriptionTrait::class, 'setDescription', 'getDescription'];
        yield [ExcerptTrait::class, 'setExcerpt', 'getExcerpt'];
        yield [NameTrait::class, 'setName', 'getName'];
        yield [NotesTrait::class, 'setNotes', 'getNotes'];
        yield [ReferenceTrait::class, 'setReference', 'getReference'];
        yield [SubtitleTrait::class, 'setSubtitle', 'getSubtitle'];
        yield [TitleTrait::class, 'setTitle', 'getTitle'];
    }

    private function makeUsing(string $trait): object
    {
        return match ($trait) {
            CodeTrait::class => new class() {
                use CodeTrait;
            },
            ContentTrait::class => new class() {
                use ContentTrait;
            },
            DescriptionTrait::class => new class() {
                use DescriptionTrait;
            },
            ExcerptTrait::class => new class() {
                use ExcerptTrait;
            },
            NameTrait::class => new class() {
                use NameTrait;
            },
            NotesTrait::class => new class() {
                use NotesTrait;
            },
            ReferenceTrait::class => new class() {
                use ReferenceTrait;
            },
            SubtitleTrait::class => new class() {
                use SubtitleTrait;
            },
            TitleTrait::class => new class() {
                use TitleTrait;
            },
            default => throw new InvalidArgumentException('Unknown trait: ' . $trait),
        };
    }
}
