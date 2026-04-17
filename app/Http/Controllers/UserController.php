<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', User::class);
        return Inertia::render('Users/Index', [
            'users' => User::latest()->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'role'     => ['required', 'in:admin,billing,sales,project,support'],
            'password' => ['required', 'min:8'],
        ]);

        User::create([...$data, 'password' => Hash::make($data['password'])]);

        return back()->with('success', 'User created.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'role'   => ['required', 'in:admin,billing,sales,project,support'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $user->update($data);
        return back()->with('success', 'User updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        $user->update(['status' => 'inactive']);
        return back()->with('success', 'User deactivated.');
    }
}
