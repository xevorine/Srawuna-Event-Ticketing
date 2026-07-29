<?php

namespace App\Enums;

enum EventReviewDecision: string
{
    case Approved = 'approved';
    case Rejected = 'rejected';
}
