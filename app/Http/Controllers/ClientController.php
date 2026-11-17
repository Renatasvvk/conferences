<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $conferences = [];
        foreach ($this->conferences as $conference) {
            if (! $conference['is_past']) {
                $conferences[] = $conference;
            }
        }

        return view('conferences.index', [
            'conferences' => $conferences,
            'section' => 'client',
            'title' => __('app.upcoming_conferences'),
        ]);
    }

    public function show(int $id): View
    {
        $conference = $this->findConference($id);
        abort_if($conference['is_past'], 404);

        return view('conferences.show', [
            'conference' => $conference,
            'section' => 'client',
            'client' => $this->users[1],
        ]);
    }

    public function register(int $id): RedirectResponse
    {
        $conference = $this->findConference($id);
        if ($conference['is_past']) {
            return redirect()->route('client.conferences.index')->with('error', __('app.past_registration'));
        }

        return redirect()->route('client.conferences.show', $id)
            ->with('status', __('app.registration_processed', ['name' => $conference['name']]));
    }
}
