<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait AttachmentsTrait
{
    /**
     * @var array<int, string>
     */
    #[ORM\Column(type: Types::JSON, nullable: false)]
    protected array $attachments = [];

    /**
     * @return array<int, string>
     */
    public function getAttachments(): array
    {
        return $this->attachments;
    }

    /**
     * @param array<int, string> $attachments
     */
    public function setAttachments(array $attachments): static
    {
        $this->attachments = $attachments;

        return $this;
    }

    public function addAttachment(string $attachment): static
    {
        if (!in_array($attachment, $this->attachments, true)) {
            $this->attachments[] = $attachment;
        }

        return $this;
    }

    public function removeAttachment(string $attachment): static
    {
        $this->attachments = array_values(
            array_filter($this->attachments, static fn (string $item): bool => $item !== $attachment)
        );

        return $this;
    }
}
