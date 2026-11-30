<?php

return [
    'required' => 'Laukas „:attribute“ yra privalomas.',
    'string' => 'Lauko „:attribute“ reikšmė turi būti tekstas.',
    'email' => 'Įveskite tinkamą el. pašto adresą.',
    'unique' => 'Šis el. pašto adresas jau naudojamas.',
    'confirmed' => 'Slaptažodžiai turi sutapti.',
    'min' => [
        'string' => 'Lauke „:attribute“ turi būti bent :min simboliai.',
    ],
    'custom' => [
        'password' => [
            'regex' => 'Patikrinkite slaptažodžio simbolius ir ilgį (iki 72 baitų).',
        ],
    ],
    'date_format' => 'Lauko „:attribute“ formatas turi būti :format.',
    'max' => [
        'string' => 'Lauke „:attribute“ leidžiama ne daugiau kaip :max simbolių.',
    ],
    'attributes' => [
        'name' => 'pavadinimas',
        'description' => 'aprašymas',
        'lecturers' => 'lektoriai',
        'date' => 'data',
        'time' => 'laikas',
        'address' => 'adresas',
        'first_name' => 'vardas',
        'last_name' => 'pavardė',
        'email' => 'el. pašto adresas',
        'password' => 'slaptažodis',
    ],
];
