<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => $this->users]);
    }

    public function edit(int $id): View
    {
        return view('admin.users.edit', ['user' => $this->findUser($id)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->findUser($id);
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        return redirect()->route('admin.users.index')->with('status', __('app.user_update_processed'));
    }
}
