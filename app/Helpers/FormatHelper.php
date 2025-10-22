<?php

namespace App\Helpers;

class FormatHelper
{
    public static function formatNumber($value)
    {
        return number_format($value, 0, ',', '.');
    }
}
