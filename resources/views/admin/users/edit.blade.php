@extends('layouts.app')
@section('title', __('app.edit_user'))
@section('content')
    @include('shared.errors')
    <form class="card card-body" method="POST" action="{{ route('admin.users.update', $user['id']) }}" novalidate>
        @csrf
        @method('PUT')
        <p class="text-secondary">{{ __('app.required_hint') }}</p>
        <div class="mb-3">
            <label class="form-label" for="first_name">{{ __('app.first_name') }}</label>
            <input class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" type="text" maxlength="255" value="{{ old('first_name', $user['first_name']) }}" required>
            @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="last_name">{{ __('app.last_name') }}</label>
            <input class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" type="text" maxlength="255" value="{{ old('last_name', $user['last_name']) }}" required>
            @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">{{ __('app.email') }}</label>
            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" maxlength="255" value="{{ old('email', $user['email']) }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ __('app.save') }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">{{ __('app.cancel') }}</a>
        </div>
    </form>
@endsection
