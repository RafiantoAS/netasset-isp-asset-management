<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetRelationship;
use App\Models\Location;

class NetworkTopologyController extends Controller
{
    public function index()
    {
        $assets = Asset::with('location')
            ->orderBy('asset_code')
            ->get();

        $relationships = AssetRelationship::with([
            'sourceAsset',
            'targetAsset',
        ])->get();

        $locations = Location::orderBy('name')->get();

        $nodes = $assets->map(function ($asset) {
            return [
                'id' => (string) $asset->id,
                'code' => $asset->asset_code,
                'name' => $asset->name,
                'type' => strtolower($asset->asset_type ?? 'unknown'),
                'status' => ucfirst($asset->status ?? 'unknown'),
                'location' => $asset->location?->name ?? 'Unassigned',
                'location_id' => $asset->location_id,
            ];
        })->values();

        $links = $relationships->map(function ($relationship) {
            return [
                'id' => (string) $relationship->id,
                'source' => (string) $relationship->source_asset_id,
                'target' => (string) $relationship->target_asset_id,
                'type' => $relationship->relationship_type,
            ];
        })->values();

        return view('network-topology.index', compact(
            'assets',
            'relationships',
            'locations',
            'nodes',
            'links'
        ));
    }
}
