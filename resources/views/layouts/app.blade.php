<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ __('app.site_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar bg-white border-bottom" aria-label="{{ __('app.navigation') }}">
    <div class="container d-flex flex-wrap gap-2">
        <a class="navbar-brand" href="{{ route('home') }}">{{ __('app.site_name') }}</a>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('client.conferences.index') }}">{{ __('app.client') }}</a>
            <a href="{{ route('employee.conferences.index') }}">{{ __('app.employee') }}</a>
            <a href="{{ route('admin.home') }}">{{ __('app.administrator') }}</a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span>{{ config('student.first_name') }} {{ config('student.last_name') }}</span>
            <button class="btn btn-outline-secondary btn-sm" type="button" disabled>{{ __('app.logout') }}</button>
        </div>
    </div>
</nav>
<main class="container py-4">
    <p class="small text-secondary">{{ __('app.demo_notice') }}</p>
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    <h1 class="h3 mb-4">@yield('title')</h1>
    @yield('content')
</main>
</body>
</html>
