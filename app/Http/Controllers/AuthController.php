<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    private const ROLES = [
        'Administrator',
        'Asset Manager',
        'Network Engineer',
        'Technician',
        'Viewer',
    ];

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        config(['database.default' => 'mysql']);
        DB::setDefaultConnection('mysql');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:mysql.users,email',
            ],
            'role' => [
                'required',
                Rule::in(self::ROLES),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        do {
            $employeeId = 'USR-' . Str::upper(Str::random(8));
        } while (
            DB::connection('mysql')
                ->table('users')
                ->where('employee_id', $employeeId)
                ->exists()
        );

        DB::connection('mysql')->transaction(function () use (
            $validated,
            $employeeId
        ) {
            $user = User::on('mysql')->create([
                'employee_id' => $employeeId,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'department' => null,
                'role' => $validated['role'],
                'status' => 'active',
                'password' => $validated['password'],
            ]);

            // Assign Spatie role.
            $user->syncRoles([$validated['role']]);

            // Save activity log to User Workspace.
            $activity = new Activity();
            $activity->setConnection('mysql');

            $activity->fill([
                'user_id' => $user->id,
                'action' => 'created',
                'module' => 'User',
                'title' => 'Account Registration',
                'description' => 'A new user account was registered.',
                'type' => 'success',
            ]);

            $activity->save();
        });

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Your account has been created successfully. You can now sign in.'
            );
    }

    public function login(Request $request)
    {
        config(['database.default' => 'mysql']);
        DB::setDefaultConnection('mysql');

        $request->session()->forget('netasset_demo');

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if (Auth::user()->status !== 'active') {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors([
                        'email' => 'Your account is inactive.',
                    ])
                    ->onlyInput('email');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'The provided credentials are incorrect.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->forget('netasset_demo');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        config(['database.default' => 'mysql']);
        DB::setDefaultConnection('mysql');

        return redirect()->route('login');
    }
}
