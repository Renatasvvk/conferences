<?php

namespace Database\Seeders;

use App\Models\Conference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [];
        foreach (['client', 'employee', 'administrator'] as $name) {
            $roles[$name] = Role::firstOrCreate(['name' => $name]);
        }

        $accounts = [
            ['Renatas', 'Levdanskij', 'renatas@example.test', 'client'],
            ['Jonas', 'Jonaitis', 'jonas@example.test', 'client'],
            ['Ona', 'Kazlauskienė', 'ona@example.test', 'employee'],
            ['Petras', 'Petraitis', 'petras@example.test', 'administrator'],
        ];
        $users = [];
        foreach ($accounts as [$firstName, $lastName, $email, $role]) {
            $user = User::firstOrCreate(['email' => $email], [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'password' => 'Konferencija123',
            ]);

            if ($user->wasRecentlyCreated) {
                $user->roles()->attach($roles[$role]->id);
            }

            $users[$email] = $user;
        }

        $basics = Conference::firstOrCreate(['name' => 'Svetainių kūrimo pagrindai'], [
            'description' => 'Paprastos svetainės',
            'lecturers' => 'Jonas Jonaitis, Ona Kazlauskienė',
            'date' => now()->addWeek()->toDateString(),
            'time' => '10:00',
            'address' => 'Vilnius, Studentų g. 10, 201 auditorija',
        ]);

        Conference::firstOrCreate(['name' => 'Laravel praktika'], [
            'description' => 'Puslapio kūrimas',
            'lecturers' => 'Petras Petraitis',
            'date' => now()->addWeeks(2)->toDateString(),
            'time' => '14:30',
            'address' => 'Kaunas, Mokslo g. 5, 103 auditorija',
        ]);

        $intro = Conference::firstOrCreate(['name' => 'PHP įvadas'], [
            'description' => 'Kodų pavyzdžiai',
            'lecturers' => 'Ona Kazlauskienė',
            'date' => now()->subWeek()->toDateString(),
            'time' => '09:00',
            'address' => 'Vilnius, Studentų g. 10, 105 auditorija',
        ]);

        $basics->participants()->syncWithoutDetaching([$users['jonas@example.test']->id]);
        $intro->participants()->syncWithoutDetaching([
            $users['renatas@example.test']->id,
            $users['jonas@example.test']->id,
        ]);
    }
}
