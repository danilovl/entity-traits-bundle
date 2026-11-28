<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Sorting;

use Doctrine\Common\Collections\{
    ArrayCollection,
    Collection
};
use Doctrine\ORM\Mapping as ORM;

/**
 * Self-referencing parent/children tree relation.
 *
 * Replace `self` annotations in the consuming entity if you need a more specific
 * type. Doctrine supports `targetEntity: self` natively.
 *
 * @property-read Collection<int, static> $children
 */
trait ParentTrait
{
    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'children')]
    #[ORM\JoinColumn(name: 'parent_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    protected ?self $parent = null;

    /**
     * @var Collection<int, static>
     */
    #[ORM\OneToMany(mappedBy: 'parent', targetEntity: self::class, cascade: ['persist'])]
    protected Collection $children;

    public function initializeParentTrait(): void
    {
        $this->children = new ArrayCollection;
    }

    public function getParent(): ?self
    {
        return $this->parent;
    }

    public function setParent(?self $parent): static
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * @return Collection<int, static>
     */
    public function getChildren(): Collection
    {
        return $this->children ??= new ArrayCollection;
    }

    public function addChild(self $child): static
    {
        $contains = $this->getChildren()->contains($child);
        if (!$contains) {
            $this->children->add($child);
            $child->setParent($this);
        }

        return $this;
    }

    public function removeChild(self $child): static
    {
        $removed = $this->getChildren()->removeElement($child);
        if ($removed) {
            if ($child->getParent() === $this) {
                $child->setParent(null);
            }
        }

        return $this;
    }

    public function isRoot(): bool
    {
        return $this->parent === null;
    }

    public function hasChildren(): bool
    {
        return !$this->getChildren()->isEmpty();
    }
}
