<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface SocialLinksAwareInterface
{
    public function getFacebook(): ?string;

    public function setFacebook(?string $facebook): static;

    public function getTwitter(): ?string;

    public function setTwitter(?string $twitter): static;

    public function getInstagram(): ?string;

    public function setInstagram(?string $instagram): static;

    public function getLinkedin(): ?string;

    public function setLinkedin(?string $linkedin): static;

    public function getYoutube(): ?string;

    public function setYoutube(?string $youtube): static;
}
