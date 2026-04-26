<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Contact;

use Doctrine\ORM\Mapping as ORM;

trait SocialLinksTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $facebook;

    #[ORM\Column(length: 255, nullable: false)]
    protected string $twitter;

    #[ORM\Column(length: 255, nullable: false)]
    protected string $instagram;

    #[ORM\Column(length: 255, nullable: false)]
    protected string $linkedin;

    #[ORM\Column(length: 255, nullable: false)]
    protected string $youtube;

    public function getFacebook(): string
    {
        return $this->facebook;
    }

    public function setFacebook(string $facebook): static
    {
        $this->facebook = $facebook;

        return $this;
    }

    public function getTwitter(): string
    {
        return $this->twitter;
    }

    public function setTwitter(string $twitter): static
    {
        $this->twitter = $twitter;

        return $this;
    }

    public function getInstagram(): string
    {
        return $this->instagram;
    }

    public function setInstagram(string $instagram): static
    {
        $this->instagram = $instagram;

        return $this;
    }

    public function getLinkedin(): string
    {
        return $this->linkedin;
    }

    public function setLinkedin(string $linkedin): static
    {
        $this->linkedin = $linkedin;

        return $this;
    }

    public function getYoutube(): string
    {
        return $this->youtube;
    }

    public function setYoutube(string $youtube): static
    {
        $this->youtube = $youtube;

        return $this;
    }
}
