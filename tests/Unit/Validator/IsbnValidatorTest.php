<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    Isbn,
    IsbnValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<IsbnValidator> */
final class IsbnValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Isbn);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidIsbn10Cases')]
    public function testValidIsbn10(string $isbn): void
    {
        $this->validator->validate($isbn, new Isbn);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidIsbn13Cases')]
    public function testValidIsbn13(string $isbn): void
    {
        $this->validator->validate($isbn, new Isbn);
        $this->assertNoViolation();
    }

    public function testInvalidChecksum10(): void
    {
        $this->validator->validate('0306406151', new Isbn);
        $this->buildViolation('Value "{{ value }}" is not a valid ISBN.')
            ->setParameter('{{ value }}', '0306406151')
            ->assertRaised();
    }

    public function testInvalidChecksum13(): void
    {
        $this->validator->validate('9783161484101', new Isbn);
        $this->buildViolation('Value "{{ value }}" is not a valid ISBN.')
            ->setParameter('{{ value }}', '9783161484101')
            ->assertRaised();
    }

    public function testIsbn10DisabledRejectsValid10(): void
    {
        $this->validator->validate('0306406152', new Isbn(allowIsbn10: false));
        $this->buildViolation('Value "{{ value }}" is not a valid ISBN.')
            ->setParameter('{{ value }}', '0306406152')
            ->assertRaised();
    }

    public function testIsbn13DisabledRejectsValid13(): void
    {
        $this->validator->validate('9783161484100', new Isbn(allowIsbn13: false));
        $this->buildViolation('Value "{{ value }}" is not a valid ISBN.')
            ->setParameter('{{ value }}', '9783161484100')
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new Isbn);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('9783161484100', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidIsbn10Cases(): Generator
    {
        yield ['0-306-40615-2'];
        yield ['0306406152'];
        yield ['0-19-852663-6'];
        yield ['043942089X']; // checksum X
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidIsbn13Cases(): Generator
    {
        yield ['978-3-16-148410-0'];
        yield ['9783161484100'];
        yield ['978-0-306-40615-7'];
    }

    protected function createValidator(): IsbnValidator
    {
        return new IsbnValidator;
    }
}
