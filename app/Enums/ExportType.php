<?php

namespace App\Enums;

enum ExportType: string
{
    case ORDERS = 'orders';
    case TICKETS = 'tickets';
}
