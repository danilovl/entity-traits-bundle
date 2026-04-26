<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Contact\{
    AddressTrait,
    EmailConfirmableTrait,
    EmailTrait,
    PhoneTrait,
    SocialLinksTrait,
    WebsiteTrait
};
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class ContactTraitsTest extends TestCase
{
    public function testAddressFormatted(): void
    {
        $entity = new class() {
            use AddressTrait;
        };
        $entity->setStreet('1 Main St');
        $entity->setCity('Berlin');
        $entity->setPostalCode('10115');
        $entity->setCountry('DE');

        self::assertSame('1 Main St, 10115 Berlin, DE', $entity->getFormattedAddress());
    }

    public function testAddressFormattedPartial(): void
    {
        $entity = new class() {
            use AddressTrait;
        };
        $entity->setCity('Paris');

        self::assertSame('Paris', $entity->getFormattedAddress());
    }

    public function testAddressFormattedEmpty(): void
    {
        $entity = new class() {
            use AddressTrait;
        };

        self::assertSame('', $entity->getFormattedAddress());
    }

    public function testEmailSetter(): void
    {
        $entity = new class() {
            use EmailTrait;
        };
        $entity->setEmail('user@example.com');

        self::assertSame('user@example.com', $entity->getEmail());
    }

    public function testEmailConfirmableFlow(): void
    {
        $entity = new class() {
            use EmailConfirmableTrait;
        };

        self::assertFalse($entity->isEmailConfirmed());
        $entity->setEmail('user@example.com');
        $entity->confirmEmail();
        self::assertTrue($entity->isEmailConfirmed());
        self::assertInstanceOf(DateTimeImmutable::class, $entity->getEmailConfirmedAt());
    }

    public function testPhone(): void
    {
        $entity = new class() {
            use PhoneTrait;
        };
        $entity->setPhone('+49 30 1234567');

        self::assertSame('+49 30 1234567', $entity->getPhone());
    }

    public function testSocialLinks(): void
    {
        $entity = new class() {
            use SocialLinksTrait;
        };
        $entity->setFacebook('fb.com/u');
        $entity->setTwitter('@user');
        $entity->setInstagram('@ig');
        $entity->setLinkedin('in/u');
        $entity->setYoutube('@yt');

        self::assertSame('fb.com/u', $entity->getFacebook());
        self::assertSame('@user', $entity->getTwitter());
        self::assertSame('@ig', $entity->getInstagram());
        self::assertSame('in/u', $entity->getLinkedin());
        self::assertSame('@yt', $entity->getYoutube());
    }

    public function testWebsite(): void
    {
        $entity = new class() {
            use WebsiteTrait;
        };
        $entity->setWebsite('https://example.com');

        self::assertSame('https://example.com', $entity->getWebsite());
    }
}
