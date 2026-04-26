<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Media;

interface AttachmentsAwareInterface
{
    /**
     * @return array<int, string>
     */
    public function getAttachments(): array;

    /**
     * @param array<int, string> $attachments
     */
    public function setAttachments(array $attachments): static;

    public function addAttachment(string $attachment): static;

    public function removeAttachment(string $attachment): static;
}
