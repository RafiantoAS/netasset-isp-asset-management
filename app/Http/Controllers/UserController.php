<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::orderBy('name')->get();

        $totalUsers = User::count();

        $activeUsers = User::where(
            'status',
            'active'
        )->count();

        $inactiveUsers = User::where(
            'status',
            'inactive'
        )->count();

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
     * Show the form for creating a new user.
     *
     * Users use a modal, so no separate create page is needed.
     */
    public function create()
    {
        return redirect()->route('users.index');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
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

        /*
        |--------------------------------------------------------------------------
        | CREATE USER
        |--------------------------------------------------------------------------
        */

        $user = User::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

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
            ->with(
                'success',
                'User successfully created.'
            );
    }

    /**
     * Display the specified user.
     *
     * Users use a details modal, so the page itself remains index.
     */
    public function show(string $id)
    {
        return redirect()->route('users.index');
    }

    /**
     * Show the form for editing the specified user.
     *
     * Users use an edit modal, so no separate edit page is needed.
     */
    public function edit(string $id)
    {
        return redirect()->route('users.index');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(
        Request $request,
        string $id
    ) {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    'users',
                    'employee_id'
                )->ignore($user->id),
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
                Rule::unique(
                    'users',
                    'email'
                )->ignore($user->id),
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

        /*
        |--------------------------------------------------------------------------
        | UPDATE USER
        |--------------------------------------------------------------------------
        */

        $user->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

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
            ->with(
                'success',
                'User berhasil diperbarui.'
            );
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $userName = $user->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE USER
        |--------------------------------------------------------------------------
        */

        $user->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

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
            ->with(
                'success',
                'User berhasil dihapus.'
            );
    }
}