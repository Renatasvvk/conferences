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
            @auth
                @if (auth()->user()->hasRole('client'))
                    <a href="{{ route('client.conferences.index') }}">{{ __('app.client') }}</a>
                @endif
                @if (auth()->user()->hasRole('employee'))
                    <a href="{{ route('employee.conferences.index') }}">{{ __('app.employee') }}</a>
                @endif
                @if (auth()->user()->hasRole('administrator'))
                    <a href="{{ route('admin.home') }}">{{ __('app.administrator') }}</a>
                @endif
            @endauth
        </div>
        <div class="d-flex align-items-center gap-2">
            @auth
                <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm" type="submit">{{ __('app.logout') }}</button>
                </form>
            @else
                <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">{{ __('app.login') }}</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">{{ __('app.create_account') }}</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container py-4">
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
