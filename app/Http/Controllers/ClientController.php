<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        return view('conferences.index', [
            'conferences' => Conference::upcoming()->orderBy('date')->orderBy('time')->get(),
            'section' => 'client',
            'title' => __('app.upcoming_conferences'),
        ]);
    }

    public function show(int $id): View
    {
        $conference = Conference::upcoming()->findOrFail($id);

        return view('conferences.show', [
            'conference' => $conference,
            'section' => 'client',
        ]);
    }

    public function register(int $id): RedirectResponse
    {
        $conference = Conference::findOrFail($id);
        if ($conference->isPast()) {
            return redirect()->route('client.conferences.index')->with('error', __('app.past_registration'));
        }

        return redirect()->route('client.conferences.show', $id)
            ->with('status', __('app.registration_processed', ['name' => $conference->name]));
    }
}
