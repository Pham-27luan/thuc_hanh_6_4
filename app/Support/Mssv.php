<?php

namespace App\Support;

class Mssv
{
    public static function prefix(): string
    {
        return (string) config('app.mssv_prefix', '23810310282');
    }

    public static function table(string $name): string
    {
        return static::prefix() . '_' . $name;
    }

    public static function slug(string $name): string
    {
        return static::prefix() . '-' . $name;
    }
}

