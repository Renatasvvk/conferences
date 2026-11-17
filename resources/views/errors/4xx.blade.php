@extends('layouts.app')
@section('title', __('app.error_title'))
@section('content')
    <div class="alert alert-warning">{{ __('app.request_error') }}</div>
    <a href="{{ route('home') }}">{{ __('app.home') }}</a>
@endsection
