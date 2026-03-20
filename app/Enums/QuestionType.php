<?php

namespace App\Enums;

enum QuestionType: string
{
    case Qcm      = 'qcm';
    case VraiFaux = 'vrai_faux';
}
