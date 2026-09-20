<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Storage;
use App\Models\Asset;
use Illuminate\Http\Request;

class StorageController extends Controller
{
    /**
     * Display Storage list.
     */
    public function index()
    {
        $storages = Storage::with('asset')
            ->latest('storage_id')
            ->get();

        $assets = Asset::orderBy('asset_code')->get();

        return view('storage.index', compact(
            'storages',
            'assets'
        ));
    }

    /**
     * Store a new Storage record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => [
                'required',
                'exists:assets,id',
            ],

            'storage_type' => [
                'required',
                'string',
                'max:50',
            ],

            'capacity_gb' => [
                'required',
                'numeric',
                'min:0',
            ],

            'used_gb' => [
                'required',
                'numeric',
                'min:0',
            ],

            'raid_type' => [
                'nullable',
                'string',
                'max:50',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Capacity Validation
        |--------------------------------------------------------------------------
        */

        if ($validated['used_gb'] > $validated['capacity_gb']) {
            return back()
                ->withInput()
                ->withErrors([
                    'used_gb' =>
                        'Used capacity cannot exceed total capacity.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE STORAGE
        |--------------------------------------------------------------------------
        */

        $storage = Storage::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Storage',
            'title' => 'Storage created',
            'description' =>
                "Storage {$storage->storage_type} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('storage.index')
            ->with(
                'success',
                'Storage created successfully.'
            );
    }

    /**
     * Update an existing Storage record.
     */
    public function update(
        Request $request,
        Storage $storage
    ) {
        $validated = $request->validate([
            'asset_id' => [
                'required',
                'exists:assets,id',
            ],

            'storage_type' => [
                'required',
                'string',
                'max:50',
            ],

            'capacity_gb' => [
                'required',
                'numeric',
                'min:0',
            ],

            'used_gb' => [
                'required',
                'numeric',
                'min:0',
            ],

            'raid_type' => [
                'nullable',
                'string',
                'max:50',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Capacity Validation
        |--------------------------------------------------------------------------
        */

        if ($validated['used_gb'] > $validated['capacity_gb']) {
            return back()
                ->withInput()
                ->withErrors([
                    'used_gb' =>
                        'Used capacity cannot exceed total capacity.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE STORAGE
        |--------------------------------------------------------------------------
        */

        $storage->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Storage',
            'title' => 'Storage updated',
            'description' =>
                "Storage {$storage->storage_type} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('storage.index')
            ->with(
                'success',
                'Storage updated successfully.'
            );
    }

    /**
     * Delete a Storage record.
     */
    public function destroy(Storage $storage)
    {
        /*
        |--------------------------------------------------------------------------
        | STORE DATA BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $storageType = $storage->storage_type;

        /*
        |--------------------------------------------------------------------------
        | DELETE STORAGE
        |--------------------------------------------------------------------------
        */

        $storage->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Storage',
            'title' => 'Storage deleted',
            'description' =>
                "Storage {$storageType} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('storage.index')
            ->with(
                'success',
                'Storage deleted successfully.'
            );
    }
}
