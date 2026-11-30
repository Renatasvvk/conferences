@extends('layouts.app')
@section('title', __('app.user_management'))
@section('content')
    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="table-light"><tr>
                <th scope="col">{{ __('app.first_name') }}</th>
                <th scope="col">{{ __('app.last_name') }}</th>
                <th scope="col">{{ __('app.email') }}</th>
                <th scope="col">{{ __('app.role') }}</th>
                <th scope="col">{{ __('app.actions') }}</th>
            </tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->first_name }}</td><td>{{ $user->last_name }}</td><td>{{ $user->email }}</td>
                    <td>
                        @foreach ($user->roles as $role)
                            {{ __('app.'.$role->name) }}{{ $loop->last ? '' : ', ' }}
                        @endforeach
                    </td>
                    <td><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.users.edit', $user->id) }}">{{ __('app.edit') }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <a href="{{ route('admin.home') }}">{{ __('app.administrator') }}</a>
@endsection
