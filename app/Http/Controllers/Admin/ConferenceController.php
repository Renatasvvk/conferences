<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        return view('conferences.index', [
            'conferences' => $this->conferences,
            'section' => 'admin',
            'title' => __('app.conference_management'),
        ]);
    }

    public function show(int $id): View
    {
        return view('conferences.show', [
            'conference' => $this->findConference($id),
            'section' => 'admin',
        ]);
    }

    public function create(): View
    {
        return view('conferences.create');
    }

    public function store(ConferenceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.create_processed', ['name' => $data['name']]));
    }

    public function edit(int $id): View
    {
        return view('conferences.edit', ['conference' => $this->findConference($id)]);
    }

    public function update(ConferenceRequest $request, int $id): RedirectResponse
    {
        $this->findConference($id);
        $data = $request->validated();

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.update_processed', ['name' => $data['name']]));
    }

    public function destroy(int $id): RedirectResponse
    {
        $conference = $this->findConference($id);
        if ($conference['is_past']) {
            return redirect()->route('admin.conferences.index')->with('error', __('app.past_delete'));
        }

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.delete_processed', ['name' => $conference['name']]));
    }
}
