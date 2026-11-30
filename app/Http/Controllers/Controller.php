<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected array $users;

    public function __construct()
    {
        $data = require app_path('Data/sample.php');
        $this->users = $data['users'];
    }

    protected function findUser(int $id): array
    {
        abort_if(! isset($this->users[$id]), 404);

        return $this->users[$id];
    }
}
