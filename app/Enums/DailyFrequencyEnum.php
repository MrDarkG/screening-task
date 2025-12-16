<?php

namespace App\Enums;

enum DailyFrequencyEnum:String
{
    case OnceTwice = "1-2";
    case ThreeForTimes = "3-4";
    case EveryDay = "5+";

}
