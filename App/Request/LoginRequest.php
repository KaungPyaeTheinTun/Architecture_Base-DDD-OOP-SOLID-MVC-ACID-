<?php

namespace App\Request;

class LoginRequest
{
    public static function rules(): array
    {
        return [
            'email' => [ 
                'required',
                'email'
            ],
            'password' => [
                'required'
            ]
        ];
    }
}
