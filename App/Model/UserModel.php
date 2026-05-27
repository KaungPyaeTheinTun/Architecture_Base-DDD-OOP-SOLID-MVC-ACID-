<?php

namespace App\Model;

class UserModel
{
    protected static $fillable = [
        'name',
        'email',
        'password'
    ];

    public static function getFillable(): array
    {
        return self::$fillable;
    }
}
