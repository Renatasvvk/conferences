<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $conferences = Conference::upcoming()
            ->withExists(['participants as is_registered' => fn (Builder $query) => $query->whereKey($userId)])
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return view('conferences.index', [
            'conferences' => $conferences,
            'section' => 'client',
            'title' => __('app.upcoming_conferences'),
        ]);
    }

    public function show(Request $request, int $id): View
    {
        $conference = Conference::upcoming()->findOrFail($id);

        return view('conferences.show', [
            'conference' => $conference,
            'section' => 'client',
            'isRegistered' => $conference->participants()->whereKey($request->user()->id)->exists(),
        ]);
    }

    public function register(Request $request, int $id): RedirectResponse
    {
        $userId = $request->user()->id;

        try {
            $registered = DB::transaction(function () use ($id, $userId) {
                $conference = Conference::findOrFail($id);
                if ($conference->isPast()) {
                    return false;
                }

                $conference->participants()->attach($userId);

                return true;
            }, 3);
        } catch (UniqueConstraintViolationException) {
            return redirect()->route('client.conferences.show', $id)
                ->with('error', __('app.duplicate_registration'));
        }

        if (! $registered) {
            return redirect()->route('client.conferences.index')->with('error', __('app.past_registration'));
        }

        return redirect()->route('client.conferences.show', $id)
            ->with('status', __('app.conference_registered'));
    }
}
