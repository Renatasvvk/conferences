@extends('layouts.app')
@section('title', $conference->name)
@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">{{ __('app.description') }}</dt>
                <dd class="col-sm-9 conference-description">{{ $conference->description }}</dd>
                <dt class="col-sm-3">{{ __('app.lecturers') }}</dt><dd class="col-sm-9">{{ $conference->lecturers }}</dd>
                <dt class="col-sm-3">{{ __('app.date') }}</dt><dd class="col-sm-9">{{ $conference->date }}</dd>
                <dt class="col-sm-3">{{ __('app.time') }}</dt><dd class="col-sm-9">{{ $conference->time }}</dd>
                <dt class="col-sm-3">{{ __('app.address') }}</dt><dd class="col-sm-9">{{ $conference->address }}</dd>
                <dt class="col-sm-3">{{ __('app.status') }}</dt><dd class="col-sm-9">{{ $conference->isPast() ? __('app.past') : __('app.upcoming') }}</dd>
            </dl>
        </div>
    </div>
    @if ($section === 'client')
        <h2 class="h5">{{ __('app.registration') }}</h2>
        @if ($isRegistered)
            <p class="text-success">{{ __('app.already_registered') }}</p>
        @else
            <form class="mb-4" method="POST" action="{{ route('client.conferences.register', $conference->id) }}">
                @csrf
                <button class="btn btn-primary" type="submit">{{ __('app.register') }}</button>
            </form>
        @endif
    @elseif ($section === 'employee')
        <h2 class="h5">{{ __('app.participants') }}</h2>
        <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead class="table-light"><tr>
                    <th scope="col">{{ __('app.first_name') }}</th>
                    <th scope="col">{{ __('app.last_name') }}</th>
                    <th scope="col">{{ __('app.email') }}</th>
                </tr></thead>
                <tbody>
                @forelse ($participants as $participant)
                    <tr><td>{{ $participant->first_name }}</td><td>{{ $participant->last_name }}</td><td>{{ $participant->email }}</td></tr>
                @empty
                    <tr><td colspan="3">{{ __('app.no_participants') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @endif
    <a href="{{ route($section.'.conferences.index') }}">{{ __('app.back') }}</a>
@endsection
