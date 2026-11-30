<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        return view('conferences.index', [
            'conferences' => Conference::orderBy('date')->orderBy('time')->get(),
            'section' => 'admin',
            'title' => __('app.conference_management'),
        ]);
    }

    public function show(int $id): View
    {
        return view('conferences.show', [
            'conference' => Conference::findOrFail($id),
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
        return view('conferences.edit', ['conference' => Conference::findOrFail($id)]);
    }

    public function update(ConferenceRequest $request, int $id): RedirectResponse
    {
        Conference::findOrFail($id);
        $data = $request->validated();

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.update_processed', ['name' => $data['name']]));
    }

    public function destroy(int $id): RedirectResponse
    {
        $conference = Conference::findOrFail($id);
        if ($conference->isPast()) {
            return redirect()->route('admin.conferences.index')->with('error', __('app.past_delete'));
        }

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.delete_processed', ['name' => $conference->name]));
    }
}
