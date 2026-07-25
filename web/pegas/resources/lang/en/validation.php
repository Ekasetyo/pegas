<?php

return [

    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa email yang valid.',
    'min' => [
        'string' => ':attribute minimal :min karakter.',
    ],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',

    'unique' => ':attribute sudah digunakan.',

    'custom' => [
        'email' => [
            'unique' => 'Email sudah terdaftar, gunakan email lain.',
        ],
    ],

    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Password',
        'password_confirmation' => 'Konfirmasi Password',
    ],

];