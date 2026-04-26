<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Media;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait AttachmentsTrait
{
    /**
     * @var array<int, string>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $attachments = null;

    /**
     * @return array<int, string>|null
     */
    public function getAttachments(): ?array
    {
        return $this->attachments;
    }

    /**
     * @param array<int, string>|null $attachments
     */
    public function setAttachments(?array $attachments): static
    {
        $this->attachments = $attachments;

        return $this;
    }

    public function addAttachment(string $attachment): static
    {
        if ($this->attachments === null) {
            $this->attachments = [];
        }

        if (!in_array($attachment, $this->attachments, true)) {
            $this->attachments[] = $attachment;
        }

        return $this;
    }

    public function removeAttachment(string $attachment): static
    {
        if ($this->attachments === null) {
            return $this;
        }

        $this->attachments = array_values(
            array_filter($this->attachments, static fn (string $item): bool => $item !== $attachment)
        );

        return $this;
    }
}
