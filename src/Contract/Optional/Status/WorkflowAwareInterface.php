<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface WorkflowAwareInterface
{
    public function getWorkflowState(): ?string;

    public function setWorkflowState(?string $workflowState): static;
}
