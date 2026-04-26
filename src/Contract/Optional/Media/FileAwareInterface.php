<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface FileAwareInterface
{
    public function getFile(): ?string;

    public function setFile(?string $file): static;

    public function getFileSize(): ?int;

    public function setFileSize(?int $fileSize): static;

    public function getMimeType(): ?string;

    public function setMimeType(?string $mimeType): static;
}
