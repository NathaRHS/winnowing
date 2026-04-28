<?php

namespace App\Services;

class Service
{
    public static function ShowName()
    {
        $file = public_path('batteryinfoview-1-27.zip');

        return basename($file);
    }
}