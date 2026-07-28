<?php

namespace App\Enums;

enum OrganizationRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case EventManager = 'event_manager';
    case Finance = 'finance';
    case CheckinManager = 'checkin_manager';
    case Viewer = 'viewer';
}
