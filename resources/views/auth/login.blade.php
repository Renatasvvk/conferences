@extends('layouts.app')
@section('title', __('app.login'))
@section('content')
    @include('shared.errors')
    <form class="card card-body" method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf
        <p class="text-secondary">{{ __('app.required_hint') }}</p>
        <div class="mb-3">
            <label class="form-label" for="email">{{ __('app.email') }}</label>
            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">{{ __('app.password') }}</label>
            <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div>
            <button class="btn btn-primary" type="submit">{{ __('app.login') }}</button>
        </div>
    </form>
@endsection
