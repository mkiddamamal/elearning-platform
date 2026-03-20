<?php

namespace App\Enums;

enum LiveSessionStatus: string
{
    case Pending   = 'pending';
    case Approved  = 'approved';
    case Cancelled = 'cancelled';
}
