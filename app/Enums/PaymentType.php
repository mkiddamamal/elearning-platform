<?php

namespace App\Enums;

enum PaymentType: string
{
    case Subscription    = 'subscription';
    case CoursePurchase  = 'course_purchase';
    case LiveBooking     = 'live_booking';
}
