<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected array $conferences;
    protected array $users;
    protected array $registrations;

    public function __construct()
    {
        $data = require app_path('Data/sample.php');
        $this->conferences = $data['conferences'];
        $this->users = $data['users'];
        $this->registrations = $data['registrations'];

        foreach ($this->conferences as $id => $conference) {
            $this->conferences[$id]['is_past'] = $conference['date'].' '.$conference['time'] < now()->format('Y-m-d H:i');
        }
    }

    protected function findConference(int $id): array
    {
        abort_if(! isset($this->conferences[$id]), 404);

        return $this->conferences[$id];
    }

    protected function findUser(int $id): array
    {
        abort_if(! isset($this->users[$id]), 404);

        return $this->users[$id];
    }
}
