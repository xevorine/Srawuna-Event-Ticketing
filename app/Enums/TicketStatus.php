<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Active     = 'active';
    case CheckedIn  = 'checked_in';
    case Void       = 'void';
    case Refunded   = 'refunded';
}
