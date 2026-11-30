@extends('layouts.app')
@section('title', __('app.create_account'))
@section('content')
    @include('shared.errors')
    <form class="card card-body" method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf
        <p class="text-secondary">{{ __('app.required_hint') }}</p>
        <div class="mb-3">
            <label class="form-label" for="first_name">{{ __('app.first_name') }}</label>
            <input class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" type="text" autocomplete="given-name" maxlength="255" value="{{ old('first_name') }}" required>
            @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="last_name">{{ __('app.last_name') }}</label>
            <input class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" type="text" autocomplete="family-name" maxlength="255" value="{{ old('last_name') }}" required>
            @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">{{ __('app.email') }}</label>
            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">{{ __('app.password') }}</label>
            <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">{{ __('app.password_confirmation') }}</label>
            <input class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div>
            <button class="btn btn-primary" type="submit">{{ __('app.create_account') }}</button>
        </div>
    </form>
@endsection
