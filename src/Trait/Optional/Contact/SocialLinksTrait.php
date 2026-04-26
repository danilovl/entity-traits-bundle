<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Contact;

use Doctrine\ORM\Mapping as ORM;

trait SocialLinksTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $facebook = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $twitter = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $instagram = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $linkedin = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $youtube = null;

    public function getFacebook(): ?string
    {
        return $this->facebook;
    }

    public function setFacebook(?string $facebook): static
    {
        $this->facebook = $facebook;

        return $this;
    }

    public function getTwitter(): ?string
    {
        return $this->twitter;
    }

    public function setTwitter(?string $twitter): static
    {
        $this->twitter = $twitter;

        return $this;
    }

    public function getInstagram(): ?string
    {
        return $this->instagram;
    }

    public function setInstagram(?string $instagram): static
    {
        $this->instagram = $instagram;

        return $this;
    }

    public function getLinkedin(): ?string
    {
        return $this->linkedin;
    }

    public function setLinkedin(?string $linkedin): static
    {
        $this->linkedin = $linkedin;

        return $this;
    }

    public function getYoutube(): ?string
    {
        return $this->youtube;
    }

    public function setYoutube(?string $youtube): static
    {
        $this->youtube = $youtube;

        return $this;
    }
}
