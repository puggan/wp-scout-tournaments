<?php

namespace App\Enum;

enum MatchStatus: string
{
    case Queue = 'QUEUE';
    case Started = 'STARTED';
    case Played = 'PLAYED';
}
