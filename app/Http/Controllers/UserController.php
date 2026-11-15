<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = TableQuery::paginate(
            User::query(),
            $request,
            ['name', 'email', 'phone'],
            [
                'role' => ['Admin', 'Employee', 'Customer'],
                'status' => ['Active', 'Inactive'],
            ],
            'id',
            ['id', 'name', 'email', 'role', 'status', 'created_at'],
        );

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'role' => ['required', Rule::in(['Admin', 'Customer', 'Employee'])],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'role' => ['required', Rule::in(['Admin', 'Customer', 'Employee'])],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($user->is(auth()->user()) && ($validated['role'] !== 'Admin' || $validated['status'] !== 'Active')) {
            return back()->withInput()->withErrors([
                'role' => 'You cannot remove your own active administrator access.',
            ]);
        }

        if (blank($validated['password'])) {
            unset($validated['password']);
        }
        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        abort_if($user->is(auth()->user()), 403, 'You cannot delete your own account.');
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
