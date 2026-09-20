<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index()
    {
        $departments = Department::orderBy('name')->get();

        $totalDepartments = Department::count();

        $activeDepartments = Department::where(
            'status',
            'active'
        )->count();

        $inactiveDepartments = Department::where(
            'status',
            'inactive'
        )->count();

        return view(
            'departments.index',
            compact(
                'departments',
                'totalDepartments',
                'activeDepartments',
                'inactiveDepartments'
            )
        );
    }

    /**
     * Show the form for creating a new department.
     *
     * Departments use a modal.
     */
    public function create()
    {
        return redirect()->route('departments.index');
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:departments,code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE DEPARTMENT
        |--------------------------------------------------------------------------
        */

        $department = Department::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Department',
            'title' => 'Department created',
            'description' => "Department {$department->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department successfully created.'
            );
    }

    /**
     * Display the specified department.
     *
     * Departments use a modal.
     */
    public function show(string $id)
    {
        return redirect()->route('departments.index');
    }

    /**
     * Show the form for editing the specified department.
     *
     * Departments use an edit modal.
     */
    public function edit(string $id)
    {
        return redirect()->route('departments.index');
    }

    /**
     * Update the specified department.
     */
    public function update(
        Request $request,
        string $id
    ) {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('departments', 'code')
                    ->ignore($department->id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE DEPARTMENT
        |--------------------------------------------------------------------------
        */

        $department->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Department',
            'title' => 'Department updated',
            'description' => "Department {$department->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department successfully updated.'
            );
    }

    /**
     * Remove the specified department.
     */
    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $departmentName = $department->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE DEPARTMENT
        |--------------------------------------------------------------------------
        */

        $department->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Department',
            'title' => 'Department deleted',
            'description' => "Department {$departmentName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department successfully deleted.'
            );
    }
}