<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait WorkflowTrait
{
    #[ORM\Column(type: Types::STRING, length: 64, nullable: false)]
    protected string $workflowState = '';

    public function getWorkflowState(): string
    {
        return $this->workflowState;
    }

    public function setWorkflowState(string $workflowState): static
    {
        $this->workflowState = $workflowState;

        return $this;
    }
}
