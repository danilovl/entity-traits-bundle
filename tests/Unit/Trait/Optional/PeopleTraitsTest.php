<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Contract\Optional\People\{
    AcademicDegreeAwareInterface,
    FirstNameAwareInterface,
    LastNameAwareInterface,
    MiddleNameAwareInterface
};
use Danilovl\EntityTraitsBundle\Enum\Gender;
use Danilovl\EntityTraitsBundle\Trait\Optional\People\{
    AcademicDegreeTrait,
    AvatarTrait,
    BirthdayTrait,
    FirstNameTrait,
    FullNameTrait,
    GenderTrait,
    LastNameTrait,
    MiddleNameTrait,
    NationalityTrait
};
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class PeopleTraitsTest extends TestCase
{
    public function testFullName(): void
    {
        $entity = new class() implements FirstNameAwareInterface, LastNameAwareInterface, MiddleNameAwareInterface, AcademicDegreeAwareInterface {
            use FirstNameTrait;
            use LastNameTrait;
            use MiddleNameTrait;
            use AcademicDegreeTrait;
            use FullNameTrait;
        };
        $entity->setFirstName('Alice');
        $entity->setMiddleName('Marie');
        $entity->setLastName('Smith');
        $entity->setDegreeBefore('Dr.');
        $entity->setDegreeAfter('PhD');

        self::assertSame('Dr. Alice Marie Smith, PhD', $entity->getFullName());
        self::assertSame('Dr. Alice Marie Smith, PhD', (string) $entity);
    }

    public function testFullNamePartial(): void
    {
        $entity = new class() implements FirstNameAwareInterface, LastNameAwareInterface {
            use FirstNameTrait;
            use LastNameTrait;
            use FullNameTrait;
        };
        $entity->setFirstName('Bob');

        self::assertSame('Bob', $entity->getFullName());
    }

    public function testGender(): void
    {
        $entity = new class() {
            use GenderTrait;
        };
        $entity->setGender(Gender::Female);
        self::assertSame(Gender::Female, $entity->getGender());
    }

    public function testBirthdayAge(): void
    {
        $entity = new class() {
            use BirthdayTrait;
        };
        self::assertNull($entity->getAge());

        $entity->setBirthday(new DateTimeImmutable('2000-04-25'));
        $now = new DateTimeImmutable('2026-04-25');
        self::assertSame(26, $entity->getAge($now));
    }

    public function testAvatarAndNationality(): void
    {
        $a = new class() {
            use AvatarTrait;
        };
        $a->setAvatar('avatar.png');
        self::assertSame('avatar.png', $a->getAvatar());

        $n = new class() {
            use NationalityTrait;
        };
        $n->setNationality('DE');
        self::assertSame('DE', $n->getNationality());
    }
}
