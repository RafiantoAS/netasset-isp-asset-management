<?php
namespace App\Http\Controllers;

use App\Models\AssetType;
use App\Models\AssetTypeField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AssetTypeFieldController extends Controller
{
    public function index()
    {
        $fields = AssetTypeField::with('assetType:id,name')
            ->orderBy('sort_order')
            ->orderBy('field_label')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $fields,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_type_id' => [
                'required',
                'integer',
                'exists:asset_types,id',
            ],
            'field_label' => [
                'required',
                'string',
                'max:150',
            ],
            'field_type' => [
                'required',
                Rule::in([
                    'text',
                    'number',
                    'ip_address',
                    'date',
                    'boolean',
                    'select',
                ]),
            ],
            'is_required' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['string', 'max:150'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $validated['field_key'] = Str::slug(
            $validated['field_label'],
            '_'
        );

        $exists = AssetTypeField::where(
            'asset_type_id',
            $validated['asset_type_id']
        )->where(
            'field_key',
            $validated['field_key']
        )->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This field already exists for the selected asset type.',
            ], 422);
        }

        $validated['is_required'] = $validated['is_required'] ?? false;
        $validated['is_active'] = $validated['is_active'] ?? true;

        $field = AssetTypeField::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset type field created successfully.',
            'data' => $field->load('assetType:id,name'),
        ], 201);
    }

    public function update(Request $request, AssetTypeField $assetTypeField)
    {
        $validated = $request->validate([
            'asset_type_id' => [
                'required',
                'integer',
                'exists:asset_types,id',
            ],
            'field_label' => [
                'required',
                'string',
                'max:150',
            ],
            'field_type' => [
                'required',
                Rule::in([
                    'text',
                    'number',
                    'ip_address',
                    'date',
                    'boolean',
                    'select',
                ]),
            ],
            'is_required' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['string', 'max:150'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $validated['field_key'] = Str::slug(
            $validated['field_label'],
            '_'
        );

        $exists = AssetTypeField::where(
            'asset_type_id',
            $validated['asset_type_id']
        )->where(
            'field_key',
            $validated['field_key']
        )->where(
            'id',
            '!=',
            $assetTypeField->id
        )->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This field already exists for the selected asset type.',
            ], 422);
        }

        $validated['is_required'] = $validated['is_required'] ?? false;

        $assetTypeField->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset type field updated successfully.',
            'data' => $assetTypeField->fresh()->load('assetType:id,name'),
        ]);
    }

    public function destroy(AssetTypeField $assetTypeField)
    {
        $assetTypeField->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset type field deleted successfully.',
        ]);
    }
}
