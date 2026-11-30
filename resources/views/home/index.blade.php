@extends('layouts.app')
@section('title', __('app.home'))
@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5">{{ __('app.student') }}</h2>
            <p class="mb-1">{{ config('student.first_name') }} {{ config('student.last_name') }}</p>
            <p class="mb-0">{{ __('app.group') }}: {{ config('student.group') }}</p>
        </div>
    </div>
    @auth
        <h2 class="h5">{{ __('app.subsystems') }}</h2>
        <div class="list-group">
            @if (auth()->user()->hasRole('client'))
                <a class="list-group-item list-group-item-action" href="{{ route('client.conferences.index') }}">
                    <strong>{{ __('app.client') }}</strong> — {{ __('app.client_description') }}
                </a>
            @endif
            @if (auth()->user()->hasRole('employee'))
                <a class="list-group-item list-group-item-action" href="{{ route('employee.conferences.index') }}">
                    <strong>{{ __('app.employee') }}</strong> — {{ __('app.employee_description') }}
                </a>
            @endif
            @if (auth()->user()->hasRole('administrator'))
                <a class="list-group-item list-group-item-action" href="{{ route('admin.home') }}">
                    <strong>{{ __('app.administrator') }}</strong> — {{ __('app.admin_description') }}
                </a>
            @endif
        </div>
    @else
        <p>{{ __('app.login_to_continue') }}</p>
    @endauth
@endsection
