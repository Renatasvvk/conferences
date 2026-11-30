@extends('layouts.app')
@section('title', $title)
@section('content')
    @if ($section === 'admin')
        <a class="btn btn-primary mb-3" href="{{ route('admin.conferences.create') }}">{{ __('app.create_conference') }}</a>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="table-light">
            <tr>
                <th scope="col">{{ __('app.name') }}</th>
                <th scope="col">{{ __('app.date') }}</th>
                <th scope="col">{{ __('app.time') }}</th>
                <th scope="col">{{ __('app.status') }}</th>
                <th scope="col">{{ __('app.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($conferences as $conference)
                <tr>
                    <td>{{ $conference->name }}</td>
                    <td>{{ $conference->date }}</td>
                    <td>{{ $conference->time }}</td>
                    <td>{{ $conference->isPast() ? __('app.past') : __('app.upcoming') }}</td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route($section.'.conferences.show', $conference->id) }}">{{ __('app.show') }}</a>
                            @if ($section === 'client')
                                @if ($conference->is_registered)
                                    <span class="small text-success">{{ __('app.already_registered') }}</span>
                                @else
                                    <form method="POST" action="{{ route('client.conferences.register', $conference->id) }}">
                                        @csrf
                                        <button class="btn btn-primary btn-sm" type="submit">{{ __('app.register') }}</button>
                                    </form>
                                @endif
                            @elseif ($section === 'admin')
                                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.conferences.edit', $conference->id) }}">{{ __('app.edit') }}</a>
                                <form method="POST" action="{{ route('admin.conferences.destroy', $conference->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" type="submit" @disabled($conference->isPast()) title="{{ $conference->isPast() ? __('app.past_delete') : __('app.delete') }}">{{ __('app.delete') }}</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">{{ __('app.no_conferences') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a href="{{ $section === 'admin' ? route('admin.home') : route('home') }}">{{ __('app.home') }}</a>
@endsection
