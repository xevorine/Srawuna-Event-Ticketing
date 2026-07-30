<?php

namespace App\Enums;

enum RefundStatus: string
{
    case Requested  = 'requested';
    case Approved   = 'approved';
    case Rejected   = 'rejected';
    case Processing = 'processing';
    case Succeeded  = 'succeeded';
    case Failed     = 'failed';
}
