<?php

namespace App\Enums;

enum RefundSource: string
{
    case Organizer     = 'organizer';
    case PlatformAdmin = 'platform_admin';
    case System        = 'system';
}
