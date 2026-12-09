<?php

namespace App\Http\Controllers;

use App\Models\AssetType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetTypeController extends Controller
{
    /**
     * Check Settings Master Data permission.
     */
    private function authorizePermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->can($permission),
            403,
            'You do not have permission to perform this action.'
        );
    }

    /**
     * Get all asset types.
     */
    public function index()
    {
        $this->authorizePermission('settings.master-data.view');

        $assetTypes = AssetType::withCount('fields')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $assetTypes,
        ]);
    }

    /**
     * Store a new asset type.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('settings.master-data.edit');

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:asset_types,code',
            ],
            'name' => ['required', 'string', 'max:100'],
            'category' => [
                'required',
                Rule::in(['Physical', 'Logical', 'Virtual']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $assetType = AssetType::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset type created successfully.',
            'data' => $assetType,
        ], 201);
    }

    /**
     * Update an existing asset type.
     */
    public function update(Request $request, AssetType $assetType)
    {
        $this->authorizePermission('settings.master-data.edit');

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('asset_types', 'code')->ignore($assetType->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'category' => [
                'required',
                Rule::in(['Physical', 'Logical', 'Virtual']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $assetType->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset type updated successfully.',
            'data' => $assetType,
        ]);
    }

    /**
     * Delete an asset type.
     */
    public function destroy(AssetType $assetType)
    {
        $this->authorizePermission('settings.master-data.edit');

        if ($assetType->fields()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this asset type because it still has configured fields.',
            ], 422);
        }

        $assetType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset type deleted successfully.',
        ]);
    }
}
