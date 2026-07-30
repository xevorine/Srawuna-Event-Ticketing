<?php

namespace App\Enums;

enum CheckinResult: string
{
    case Success = 'success';
    case Duplicate = 'duplicate';
    case InvalidTicket = 'invalid_ticket';
    case WrongEvent = 'wrong_event';
    case TicketVoid = 'ticket_void';
    case WindowClosed = 'window_closed';
}
