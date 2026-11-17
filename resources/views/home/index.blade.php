@extends('layouts.app')
@section('title', __('app.home'))
@section('content')
    <p class="small text-secondary">{{ __('app.demo_notice') }}</p>
    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5">{{ __('app.student') }}</h2>
            <p class="mb-1">{{ config('student.first_name') }} {{ config('student.last_name') }}</p>
            <p class="mb-0">{{ __('app.group') }}: {{ config('student.group') }}</p>
        </div>
    </div>
    <h2 class="h5">{{ __('app.subsystems') }}</h2>
    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="{{ route('client.conferences.index') }}">
            <strong>{{ __('app.client') }}</strong> — {{ __('app.client_description') }}
        </a>
        <a class="list-group-item list-group-item-action" href="{{ route('employee.conferences.index') }}">
            <strong>{{ __('app.employee') }}</strong> — {{ __('app.employee_description') }}
        </a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.home') }}">
            <strong>{{ __('app.administrator') }}</strong> — {{ __('app.admin_description') }}
        </a>
    </div>
@endsection
