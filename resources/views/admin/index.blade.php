@extends('layouts.app')
@section('title', __('app.administrator'))
@section('content')
    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="{{ route('admin.conferences.index') }}">{{ __('app.conference_management') }}</a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.users.index') }}">{{ __('app.user_management') }}</a>
    </div>
@endsection
