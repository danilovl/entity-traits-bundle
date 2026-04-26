<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Enum;

enum WorkflowState: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case InReview = 'in_review';
    case Approved = 'approved';
    case Published = 'published';
    case Rejected = 'rejected';
    case Archived = 'archived';
    case Cancelled = 'cancelled';
}
