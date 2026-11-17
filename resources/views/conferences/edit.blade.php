@extends('layouts.app')
@section('title', __('app.edit_conference'))
@section('content')
    @include('shared.errors')
    <form class="card card-body" method="POST" action="{{ route('admin.conferences.update', $conference['id']) }}" novalidate>
        @csrf
        @method('PUT')
        @include('conferences.fields')
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">{{ __('app.save') }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.conferences.index') }}">{{ __('app.cancel') }}</a>
        </div>
    </form>
@endsection
