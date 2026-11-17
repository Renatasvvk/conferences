<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        return view('conferences.index', [
            'conferences' => $this->conferences,
            'section' => 'employee',
            'title' => __('app.all_conferences'),
        ]);
    }

    public function show(int $id): View
    {
        $conference = $this->findConference($id);
        $participants = [];
        foreach ($this->registrations[$id] as $userId) {
            $participants[] = $this->users[$userId];
        }

        return view('conferences.show', [
            'conference' => $conference,
            'section' => 'employee',
            'participants' => $participants,
        ]);
    }
}
