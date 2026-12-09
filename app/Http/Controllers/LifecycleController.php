<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Status;
use Illuminate\Http\Request;

class LifecycleController extends Controller
{
    /**
     * Display lifecycle/status registry.
     */
    public function index(Request $request)
{
    abort_unless(
        $request->user()->can('lifecycle.view'),
        403
    );

    $query = Status::query();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(
                'name',
                'like',
                '%' . $search . '%'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | GROUP FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('group') &&
            $request->group !== 'all'
        ) {
            $query->where(
                'group',
                $request->group
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ACTIVE FILTER
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('active') &&
            $request->active !== 'all'
        ) {
            $query->where(
                'is_active',
                $request->active === 'active'
            );
        }

        $statuses = $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalStatus = Status::count();

        $lifecycleStatus = Status::where(
            'group',
            'lifecycle'
        )->count();

        $operationalStatus = Status::where(
            'group',
            'operational'
        )->count();

        $activeStatus = Status::where(
            'is_active',
            true
        )->count();

        return view(
            'lifecycle.index',
            compact(
                'statuses',
                'totalStatus',
                'lifecycleStatus',
                'operationalStatus',
                'activeStatus'
            )
        );
    }

    /**
     * Store a new status.
     */
    public function store(Request $request)
{
    abort_unless(
        $request->user()->can('lifecycle.create'),
        403
    );

    $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'group' => [
                'required',
                'in:lifecycle,operational',
            ],

            'color' => [
                'required',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:1',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE STATUS
        |--------------------------------------------------------------------------
        */

        $status = Status::create([
            'name' => $validated['name'],
            'group' => $validated['group'],
            'color' => $validated['color'],
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Lifecycle',
            'title' => 'Status created',
            'description' => "Status {$status->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('lifecycle.index')
            ->with(
                'success',
                'Status berhasil ditambahkan.'
            );
    }

    /**
     * Update an existing status.
     */
  public function update(
    Request $request,
    Status $lifecycle
) {
    abort_unless(
        $request->user()->can('lifecycle.edit'),
        403
    );

    $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'group' => [
                'required',
                'in:lifecycle,operational',
            ],

            'color' => [
                'required',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:1',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS
        |--------------------------------------------------------------------------
        */

        $lifecycle->update([
            'name' => $validated['name'],
            'group' => $validated['group'],
            'color' => $validated['color'],
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Lifecycle',
            'title' => 'Status updated',
            'description' => "Status {$lifecycle->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('lifecycle.index')
            ->with(
                'success',
                'Status berhasil diperbarui.'
            );
    }

    /**
     * Delete a status.
     */
    public function destroy(Request $request, Status $lifecycle)
{
    abort_unless(
        $request->user()->can('lifecycle.delete'),
        403
    );
        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $statusName = $lifecycle->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE STATUS
        |--------------------------------------------------------------------------
        */

        $lifecycle->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Lifecycle',
            'title' => 'Status deleted',
            'description' => "Status {$statusName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('lifecycle.index')
            ->with(
                'success',
                'Status berhasil dihapus.'
            );
    }
}
