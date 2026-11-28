<?php

namespace App\Services;

class WhatsappNumber
{
    public static function valid(mixed $number): string
    {
        return is_string($number) && preg_match('/^[1-9][0-9]{7,14}$/D', $number) ? $number : '';
    }
}
