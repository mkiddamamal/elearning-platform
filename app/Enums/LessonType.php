<?php

namespace App\Enums;

enum LessonType: string
{
    case Video = 'video';
    case Pdf   = 'pdf';
    case Text  = 'text';
}
