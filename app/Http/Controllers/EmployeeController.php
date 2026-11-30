<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        return view('conferences.index', [
            'conferences' => Conference::orderBy('date')->orderBy('time')->get(),
            'section' => 'employee',
            'title' => __('app.all_conferences'),
        ]);
    }

    public function show(int $id): View
    {
        $conference = Conference::findOrFail($id);

        return view('conferences.show', [
            'conference' => $conference,
            'section' => 'employee',
            'participants' => $conference->participants()->orderBy('last_name')->orderBy('first_name')->get(),
        ]);
    }
}
