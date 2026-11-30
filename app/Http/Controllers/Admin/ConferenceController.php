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
        Conference::create($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.conference_created'));
    }

    public function edit(int $id): View
    {
        return view('conferences.edit', ['conference' => Conference::findOrFail($id)]);
    }

    public function update(ConferenceRequest $request, int $id): RedirectResponse
    {
        $conference = Conference::findOrFail($id);
        $conference->update($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.conference_updated'));
    }

    public function destroy(int $id): RedirectResponse
    {
        if (Conference::upcoming()->whereKey($id)->delete() === 0) {
            Conference::findOrFail($id);

            return redirect()->route('admin.conferences.index')->with('error', __('app.past_delete'));
        }

        return redirect()->route('admin.conferences.index')
            ->with('status', __('app.conference_deleted'));
    }
}
