<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;

trait FileTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $file;

    #[ORM\Column(nullable: false)]
    protected int $fileSize;

    #[ORM\Column(length: 100, nullable: false)]
    protected string $mimeType;

    public function getFile(): string
    {
        return $this->file;
    }

    public function setFile(string $file): static
    {
        $this->file = $file;

        return $this;
    }

    public function getFileSize(): int
    {
        return $this->fileSize;
    }

    public function setFileSize(int $fileSize): static
    {
        $this->fileSize = $fileSize;

        return $this;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function setMimeType(string $mimeType): static
    {
        $this->mimeType = $mimeType;

        return $this;
    }
}
