<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    /**
     * Display a listing of providers.
     */
    public function index()
    {
        $providers = Provider::orderBy('name')->get();

        $totalProviders = Provider::count();

        $activeProviders = Provider::where(
            'status',
            'active'
        )->count();

        $inactiveProviders = Provider::where(
            'status',
            'inactive'
        )->count();

        return view(
            'providers.index',
            compact(
                'providers',
                'totalProviders',
                'activeProviders',
                'inactiveProviders'
            )
        );
    }

    /**
     * Show the form for creating a new provider.
     *
     * Provider uses a modal, so no separate create page is needed.
     */
    public function create()
    {
        return redirect()->route('providers.index');
    }

    /**
     * Store a newly created provider.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'provider_type' => [
                'required',
                'string',
                'max:255',
            ],

            'asn' => [
                'nullable',
                'string',
                'max:255',
            ],

            'contact' => [
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'address' => [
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
        | GENERATE PROVIDER CODE
        |--------------------------------------------------------------------------
        */

        $nextNumber = Provider::max('id') + 1;

        $validated['provider_code'] = 'PRV-' . str_pad(
            $nextNumber,
            4,
            '0',
            STR_PAD_LEFT
        );

        /*
        |--------------------------------------------------------------------------
        | CREATE PROVIDER
        |--------------------------------------------------------------------------
        */

        $provider = Provider::create($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'module' => 'Provider',
            'title' => 'Provider created',
            'description' => "Provider {$provider->name} was created.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('providers.index')
            ->with(
                'success',
                'Provider berhasil ditambahkan.'
            );
    }

    /**
     * Display the specified provider.
     */
    public function show(string $id)
    {
        $provider = Provider::findOrFail($id);

        return view(
            'providers.show',
            compact('provider')
        );
    }

    /**
     * Show the form for editing the specified provider.
     *
     * Provider uses a modal.
     */
    public function edit(string $id)
    {
        $provider = Provider::findOrFail($id);

        return view(
            'providers.edit',
            compact('provider')
        );
    }

    /**
     * Update the specified provider.
     */
    public function update(
        Request $request,
        string $id
    ) {
        $provider = Provider::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'provider_type' => [
                'required',
                'string',
                'max:255',
            ],

            'asn' => [
                'nullable',
                'string',
                'max:255',
            ],

            'contact' => [
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'address' => [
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
        | UPDATE PROVIDER
        |--------------------------------------------------------------------------
        */

        $provider->update($validated);

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'module' => 'Provider',
            'title' => 'Provider updated',
            'description' => "Provider {$provider->name} was updated.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('providers.index')
            ->with(
                'success',
                'Provider berhasil diperbarui.'
            );
    }

    /**
     * Remove the specified provider.
     */
    public function destroy(string $id)
    {
        $provider = Provider::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | STORE NAME BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        $providerName = $provider->name;

        /*
        |--------------------------------------------------------------------------
        | DELETE PROVIDER
        |--------------------------------------------------------------------------
        */

        $provider->delete();

        /*
        |--------------------------------------------------------------------------
        | RECENT ACTIVITY
        |--------------------------------------------------------------------------
        */

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'module' => 'Provider',
            'title' => 'Provider deleted',
            'description' => "Provider {$providerName} was deleted.",
            'type' => 'success',
        ]);

        return redirect()
            ->route('providers.index')
            ->with(
                'success',
                'Provider berhasil dihapus.'
            );
    }
}