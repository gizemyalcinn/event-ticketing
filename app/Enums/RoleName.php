<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case Organizer = 'organizer';
    case Attendee = 'attendee';
}
