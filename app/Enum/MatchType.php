<?php

namespace App\Enum;

enum MatchType: string
{
    case Group = 'GROUP';
    case PlayOff = 'PLAYOFF';
    case Other = 'OTHER';
    case Hidden = 'HIDDEN';
}
