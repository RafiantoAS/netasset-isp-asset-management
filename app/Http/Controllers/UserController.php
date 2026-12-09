<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Allow access to Users module only for Administrator.
     */
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->user()?->hasRole('Administrator'),
            403
        );
    }

    /**
     * Display a listing of users.
     */
    public function index()
    {
        $this->authorizeAdministrator();

        $users = User::orderBy('name')->get();
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $inactiveUsers = User::where('status', 'inactive')->count();

        return view(
            'users.index',
            compact(
                'users',
                'totalUsers',
                'activeUsers',
                'inactiveUsers'
            )
        );
    }

    /**
     * Users use a modal, so no separate create page is needed.
     */
    public function create()
    {
        $this->authorizeAdministrator();

        return redirect()->route('users.index');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'string',
                'max:50',
                'unique:users,employee_id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'department' => [
                'required',
                'string',
                'max:255',
            ],
            'role' => [
                'required',
                'string',
                'max:100',
            ],
            'status' => [
                'required',
                'in:active,inactive',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ]);

        $user = User::create($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'User',
            'title' => 'User created',
            'description' => "User {$user->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User successfully created.');
    }

    /**
     * Display the specified user.
     */
    public function show(string $id)
    {
        $this->authorizeAdministrator();

        return redirect()->route('users.index');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(string $id)
    {
        $this->authorizeAdministrator();

        return redirect()->route('users.index');
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizeAdministrator();

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'employee_id')->ignore($user->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'department' => [
                'required',
                'string',
                'max:255',
            ],
            'role' => [
                'required',
                'string',
                'max:255',
            ],
            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        $user->update($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'User',
            'title' => 'User updated',
            'description' => "User {$user->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(string $id)
    {
        $this->authorizeAdministrator();

        $user = User::findOrFail($id);
        $userName = $user->name;

        $user->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'User',
            'title' => 'User deleted',
            'description' => "User {$userName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
