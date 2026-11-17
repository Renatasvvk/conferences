<?php

// Example data is rebuilt for each request and is never written to storage.
return [
    'conferences' => [
        1 => [
            'id' => 1,
            'name' => 'Svetainių kūrimo pagrindai',
            'description' => 'HTML, CSS ir PHP panaudojimas kuriant paprastą svetainę.',
            'lecturers' => 'Jonas Jonaitis, Ona Kazlauskienė',
            'date' => now()->addDays(7)->toDateString(),
            'time' => '10:00',
            'address' => 'Vilnius, Studentų g. 10, 201 auditorija',
        ],
        2 => [
            'id' => 2,
            'name' => 'Laravel praktika',
            'description' => 'Maršrutai, valdikliai, Blade rodiniai ir formų duomenų tikrinimas.',
            'lecturers' => 'Petras Petraitis',
            'date' => now()->addDays(14)->toDateString(),
            'time' => '14:30',
            'address' => 'Kaunas, Mokslo g. 5, 103 auditorija',
        ],
        3 => [
            'id' => 3,
            'name' => 'PHP įvadas',
            'description' => 'Kintamieji, masyvai, ciklai ir funkcijos. Įvykusios konferencijos pavyzdys.',
            'lecturers' => 'Ona Kazlauskienė',
            'date' => now()->subDays(7)->toDateString(),
            'time' => '09:00',
            'address' => 'Vilnius, Studentų g. 10, 105 auditorija',
        ],
    ],
    'users' => [
        1 => ['id' => 1, 'first_name' => 'Renatas', 'last_name' => 'Levdanskij', 'email' => 'renatas@example.test', 'role' => 'client'],
        2 => ['id' => 2, 'first_name' => 'Jonas', 'last_name' => 'Jonaitis', 'email' => 'jonas@example.test', 'role' => 'client'],
        3 => ['id' => 3, 'first_name' => 'Ona', 'last_name' => 'Kazlauskienė', 'email' => 'ona@example.test', 'role' => 'employee'],
        4 => ['id' => 4, 'first_name' => 'Petras', 'last_name' => 'Petraitis', 'email' => 'petras@example.test', 'role' => 'administrator'],
    ],
    // Keys are conference IDs; values contain registered client IDs.
    'registrations' => [1 => [2], 2 => [], 3 => [1, 2]],
];
