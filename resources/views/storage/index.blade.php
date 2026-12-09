@extends('layouts.app')







@section('title', 'Storage')



@section('breadcrumb')

    Virtual Resources / Storage

@endsection



@section('topbar_title')

    Storage

@endsection



@section('topbar_subtitle')

    Manage storage resources and capacity information

@endsection



@section('topbar_actions')

    @can('storage.create')
        <button
            type="button"
            class="topbar-action-primary"
            onclick="openStorageModal()"
        >
            + Add Storage
        </button>
    @endcan

@endsection





@section('content')



@php

    /*

    |--------------------------------------------------------------------------

    | STORAGE TYPE STATISTICS

    |--------------------------------------------------------------------------

    */



    $storageTypeCounts = [

        'HDD'   => $storages->where('storage_type', 'HDD')->count(),

        'SSD'   => $storages->where('storage_type', 'SSD')->count(),

        'NVMe'  => $storages->where('storage_type', 'NVMe')->count(),

        'SAS'   => $storages->where('storage_type', 'SAS')->count(),

        'SATA'  => $storages->where('storage_type', 'SATA')->count(),

        'SAN'   => $storages->where('storage_type', 'SAN')->count(),

        'NAS'   => $storages->where('storage_type', 'NAS')->count(),

        'Other' => $storages->where('storage_type', 'Other')->count(),

    ];



    $totalStorages = $storages->count();

@endphp





<div class="page-content">



    {{-- =========================================================

         SUCCESS MESSAGE

    ========================================================== --}}



    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif





    {{-- =========================================================

         VALIDATION ERRORS

    ========================================================== --}}



    @if($errors->any())

        <div class="alert alert-danger">



            <strong>Please fix the following:</strong>



            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>



        </div>

    @endif





    {{-- =========================================================

         STORAGE MAIN CARD

         SAME STRUCTURE AS CERTIFICATES

    ========================================================== --}}



    <section class="card storage-card">



        {{-- =====================================================

             SEARCH + FILTER TOOLBAR

        ====================================================== --}}



        <div class="table-toolbar storage-toolbar">



            <div class="table-search">



                <input

                    type="text"

                    id="storageSearch"

                    class="form-control"

                    placeholder="Search storage..."

                    autocomplete="off"

                >



            </div>





            <div class="table-filter">



                <select

                    id="storageTypeFilter"

                    class="form-control"

                >



                    <option value="">

                        All Types

                    </option>



                    <option value="HDD">

                        HDD

                    </option>



                    <option value="SSD">

                        SSD

                    </option>



                    <option value="NVMe">

                        NVMe

                    </option>



                    <option value="SAS">

                        SAS

                    </option>



                    <option value="SATA">

                        SATA

                    </option>



                    <option value="SAN">

                        SAN

                    </option>



                    <option value="NAS">

                        NAS

                    </option>



                    <option value="Other">

                        Other

                    </option>



                </select>



            </div>



        </div>





        {{-- =====================================================

             STORAGE STATISTICS

        ====================================================== --}}



        <div class="storage-stats">



            {{-- TOTAL --}}

            <div

                class="storage-stat-card storage-stat-total"

                data-storage-type=""

            >

                <div class="storage-stat-label">

                    TOTAL STORAGES

                </div>



                <div class="storage-stat-value">

                    {{ $totalStorages }}

                </div>

            </div>





            {{-- HDD --}}

            <div

                class="storage-stat-card"

                data-storage-type="HDD"

            >

                <div class="storage-stat-label">

                    HDD

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['HDD'] }}

                </div>

            </div>





            {{-- SSD --}}

            <div

                class="storage-stat-card"

                data-storage-type="SSD"

            >

                <div class="storage-stat-label">

                    SSD

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['SSD'] }}

                </div>

            </div>





            {{-- NVMe --}}

            <div

                class="storage-stat-card"

                data-storage-type="NVMe"

            >

                <div class="storage-stat-label">

                    NVMe

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['NVMe'] }}

                </div>

            </div>





            {{-- SAS --}}

            <div

                class="storage-stat-card"

                data-storage-type="SAS"

            >

                <div class="storage-stat-label">

                    SAS

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['SAS'] }}

                </div>

            </div>





            {{-- SATA --}}

            <div

                class="storage-stat-card"

                data-storage-type="SATA"

            >

                <div class="storage-stat-label">

                    SATA

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['SATA'] }}

                </div>

            </div>





            {{-- SAN --}}

            <div

                class="storage-stat-card"

                data-storage-type="SAN"

            >

                <div class="storage-stat-label">

                    SAN

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['SAN'] }}

                </div>

            </div>





            {{-- NAS --}}

            <div

                class="storage-stat-card"

                data-storage-type="NAS"

            >

                <div class="storage-stat-label">

                    NAS

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['NAS'] }}

                </div>

            </div>





            {{-- OTHER --}}

            <div

                class="storage-stat-card"

                data-storage-type="Other"

            >

                <div class="storage-stat-label">

                    OTHER

                </div>



                <div class="storage-stat-value">

                    {{ $storageTypeCounts['Other'] }}

                </div>

            </div>



        </div>





        {{-- =====================================================

             STORAGE TABLE

        ====================================================== --}}



        <div class="table-wrapper">



            <table

                class="data-table storage-table"

                id="storageTable"

            >



                <thead>



                    <tr>



                        <th class="storage-id-column">

                            ID

                        </th>



                        <th class="storage-asset-column">

                            ASSET

                        </th>



                        <th class="storage-type-column">

                            STORAGE TYPE

                        </th>



                        <th class="storage-capacity-column">

                            CAPACITY

                        </th>



                        <th class="storage-used-column">

                            USED

                        </th>



                        <th class="storage-usage-column">

                            USAGE

                        </th>



                        <th class="storage-raid-column">

                            RAID

                        </th>



                        <th class="storage-description-column">

                            DESCRIPTION

                        </th>



                        <th class="storage-actions-column">

                            ACTIONS

                        </th>



                    </tr>



                </thead>





                <tbody>



                    @forelse($storages as $storage)



                        @php



                            $capacity = (float) $storage->capacity_gb;



                            $used = (float) $storage->used_gb;



                            $usagePercentage = $capacity > 0

                                ? min(

                                    100,

                                    ($used / $capacity) * 100

                                )

                                : 0;



                        @endphp





                        <tr

                            data-storage-type="{{ $storage->storage_type }}"

                            data-storage-search="

                                {{ strtolower(

                                    ($storage->asset->asset_code ?? '') . ' ' .

                                    ($storage->asset->name ?? '') . ' ' .

                                    ($storage->storage_type ?? '') . ' ' .

                                    ($storage->raid_type ?? '') . ' ' .

                                    ($storage->description ?? '')

                                ) }}

                            "

                        >



                            {{-- =================================================

                                 ID

                            ================================================== --}}



                            <td class="storage-id-cell mono-cell">



                                #{{ $storage->storage_id }}



                            </td>





                            {{-- =================================================

                                 ASSET

                            ================================================== --}}



                            <td class="storage-asset-cell">



                                @if($storage->asset)



                                    <div class="asset-cell">



                                        <span class="asset-code">

                                            {{ $storage->asset->asset_code }}

                                        </span>



                                        <span class="asset-name">

                                            {{ $storage->asset->name }}

                                        </span>



                                    </div>



                                @else



                                    <span class="muted-text">

                                        —

                                    </span>



                                @endif



                            </td>





                            {{-- =================================================

                                 STORAGE TYPE

                            ================================================== --}}



                            <td class="storage-type-cell">



                                <span class="type-badge">

                                    {{ $storage->storage_type }}

                                </span>



                            </td>





                            {{-- =================================================

                                 CAPACITY

                            ================================================== --}}



                            <td class="storage-capacity-cell mono-cell">



                                {{ number_format($capacity, 2) }}

                                GB



                            </td>





                            {{-- =================================================

                                 USED

                            ================================================== --}}



                            <td class="storage-used-cell mono-cell">



                                {{ number_format($used, 2) }}

                                GB



                            </td>





                            {{-- =================================================

                                 USAGE

                            ================================================== --}}



                            <td class="storage-usage-cell">



                                <div class="usage-cell">



                                    <div class="usage-label">



                                        <span>

                                            {{ number_format(

                                                $usagePercentage,

                                                1

                                            ) }}%

                                        </span>



                                    </div>





                                    <div class="usage-bar">



                                        <div

                                            class="usage-bar-fill"

                                            style="

                                                width: {{ $usagePercentage }}%;

                                            "

                                        ></div>



                                    </div>



                                </div>



                            </td>





                            {{-- =================================================

                                 RAID

                            ================================================== --}}



                            <td class="storage-raid-cell">



                                @if($storage->raid_type)



                                    <span class="raid-badge">

                                        {{ $storage->raid_type }}

                                    </span>



                                @else



                                    <span class="muted-text">

                                        —

                                    </span>



                                @endif



                            </td>





                            {{-- =================================================

                                 DESCRIPTION

                            ================================================== --}}



                            <td class="storage-description-cell">



                                @if($storage->description)



                                    <span

                                        class="description-cell"

                                        title="{{ $storage->description }}"

                                    >

                                        {{ \Illuminate\Support\Str::limit(

                                            $storage->description,

                                            40

                                        ) }}

                                    </span>



                                @else



                                    <span class="muted-text">

                                        —

                                    </span>



                                @endif



                            </td>





                            {{-- =================================================

                                 ACTIONS

                            ================================================== --}}



                            <td class="storage-actions-cell">



                                <div class="actions-cell">



                                    <button

                                        type="button"

                                        class="action-btn action-view"

                                        onclick="viewStorage(

                                            {{ $storage->storage_id }}

                                        )"

                                    >

                                        View

                                    </button>





                                    @can('storage.edit')
                                    <button

                                        type="button"

                                        class="action-btn action-edit"

                                        onclick="editStorage(

                                            {{ $storage->storage_id }}

                                        )"

                                    >

                                        Edit

                                    </button>





                                    @endcan

                                    @can('storage.delete')
                                    <button

                                        type="button"

                                        class="action-btn action-delete"

                                        onclick="deleteStorage(

                                            {{ $storage->storage_id }}

                                        )"

                                    >

                                        Delete

                                    </button>
                                    @endcan

                                </div>



                            </td>



                        </tr>



                    @empty



                        <tr id="emptyStorageRow">



                            <td

                                colspan="9"

                                class="empty-state"

                            >



                                <div class="empty-state-title">

                                    No storage resources found

                                </div>



                                <div class="empty-state-text">

                                    Add your first storage resource

                                    to get started.

                                </div>



                            </td>



                        </tr>



                    @endforelse



                    <tr

                        id="storageNoResultsRow"

                        class="storage-no-results-row"

                        style="display: none;"

                    >



                        <td

                            colspan="9"

                            class="empty-state"

                        >



                            <div class="empty-state-title">

                                No matching storage resources

                            </div>



                            <div class="empty-state-text">

                                Try changing your search or filter.

                            </div>



                        </td>



                    </tr>



                </tbody>



            </table>



        </div>



    </section>



</div>







{{-- =========================================================

     ADD STORAGE MODAL

========================================================= --}}



{{-- ADD STORAGE MODAL --}}

@can('storage.create')
<x-modals.form
    id="storageAddModal"
    eyebrow="VIRTUAL RESOURCES"
    title="Add Storage"
    description="Register a new storage resource and define its capacity."
    formId="storageAddForm"
    submitText="Add Storage"
>
    @csrf
    <div id="storageAddFormConfig"
         data-store-action="{{ route('storage.store') }}"></div>

    <div class="form-section">

        <div class="form-section-title">CORE INFORMATION</div>



        <div class="form-grid">

            <div class="form-group">

                <label for="add_asset_id">

                    Asset <span class="required">*</span>

                </label>



                <select

                    name="asset_id"

                    id="add_asset_id"

                    class="form-control"

                    required

                >

                    <option value="">Select asset</option>



                    @foreach($assets as $asset)

                        <option

                            value="{{ $asset->id }}"

                            {{ old('asset_id') == $asset->id ? 'selected' : '' }}

                        >

                            {{ $asset->asset_code }} — {{ $asset->name }}

                        </option>

                    @endforeach

                </select>

            </div>



            <div class="form-group">

                <label for="add_storage_type">

                    Storage Type <span class="required">*</span>

                </label>



                <select

                    name="storage_type"

                    id="add_storage_type"

                    class="form-control"

                    required

                >

                    <option value="">Select storage type</option>



                    @foreach(['HDD', 'SSD', 'NVMe', 'SAS', 'SATA', 'SAN', 'NAS', 'Other'] as $type)

                        <option

                            value="{{ $type }}"

                            {{ old('storage_type') === $type ? 'selected' : '' }}

                        >

                            {{ $type }}

                        </option>

                    @endforeach

                </select>

            </div>



            <div class="form-group">

                <label for="add_capacity_gb">

                    Capacity (GB) <span class="required">*</span>

                </label>



                <input

                    type="number"

                    name="capacity_gb"

                    id="add_capacity_gb"

                    class="form-control"

                    min="0"

                    step="0.01"

                    value="{{ old('capacity_gb') }}"

                    placeholder="e.g. 1024"

                    required

                >

            </div>



            <div class="form-group">

                <label for="add_used_gb">

                    Used (GB) <span class="required">*</span>

                </label>



                <input

                    type="number"

                    name="used_gb"

                    id="add_used_gb"

                    class="form-control"

                    min="0"

                    step="0.01"

                    value="{{ old('used_gb', 0) }}"

                    placeholder="e.g. 450"

                    required

                >

            </div>



            <div class="form-group">

                <label for="add_raid_type">RAID Type</label>



                <select

                    name="raid_type"

                    id="add_raid_type"

                    class="form-control"

                >

                    <option value="">None / Not Applicable</option>



                    @foreach(['RAID 0', 'RAID 1', 'RAID 5', 'RAID 6', 'RAID 10', 'Other'] as $raid)

                        <option

                            value="{{ $raid }}"

                            {{ old('raid_type') === $raid ? 'selected' : '' }}

                        >

                            {{ $raid }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

    </div>



    <div class="form-section">

        <div class="form-section-title">ADDITIONAL INFORMATION</div>



        <div class="form-group form-group-full">

            <label for="add_description">Description</label>



            <textarea

                name="description"

                id="add_description"

                class="form-control"

                rows="4"

                placeholder="Optional storage description..."

            >{{ old('description') }}</textarea>

        </div>

    </div>

</x-modals.form>
@endcan

@can('storage.edit')
{{-- EDIT STORAGE — SHARED MASTER FORM --}}
@foreach($storages as $storage)
<x-modals.form
    id="storageEditModal{{ $storage->storage_id }}"
    eyebrow="VIRTUAL RESOURCES"
    title="Edit Storage"
    description="Update storage configuration and capacity information."
    formId="storageEditForm{{ $storage->storage_id }}"
    submitText="Save Changes"
>
    @csrf
    <input type="hidden" name="_method" value="PUT">
    <div class="storage-edit-form-config"
         data-storage-id="{{ $storage->storage_id }}"
         data-resource-url="{{ url('/storage') }}"></div>

    <div class="form-section">
        <div class="form-section-title">CORE INFORMATION</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="edit_asset_id_{{ $storage->storage_id }}">Asset <span class="required">*</span></label>
                <select name="asset_id" id="edit_asset_id_{{ $storage->storage_id }}" class="form-control" required>
                    <option value="">Select asset</option>
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}" {{ (string) old('asset_id', $storage->asset_id) === (string) $asset->id ? 'selected' : '' }}>
                            {{ $asset->asset_code }} — {{ $asset->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="edit_storage_type_{{ $storage->storage_id }}">Storage Type <span class="required">*</span></label>
                <select name="storage_type" id="edit_storage_type_{{ $storage->storage_id }}" class="form-control" required>
                    <option value="">Select storage type</option>
                    @foreach(['HDD', 'SSD', 'NVMe', 'SAS', 'SATA', 'SAN', 'NAS', 'Other'] as $type)
                        <option value="{{ $type }}" {{ old('storage_type', $storage->storage_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="edit_capacity_gb_{{ $storage->storage_id }}">Capacity (GB) <span class="required">*</span></label>
                <input type="number" name="capacity_gb" id="edit_capacity_gb_{{ $storage->storage_id }}" class="form-control" min="0" step="0.01" value="{{ old('capacity_gb', $storage->capacity_gb) }}" required>
            </div>

            <div class="form-group">
                <label for="edit_used_gb_{{ $storage->storage_id }}">Used (GB) <span class="required">*</span></label>
                <input type="number" name="used_gb" id="edit_used_gb_{{ $storage->storage_id }}" class="form-control" min="0" step="0.01" value="{{ old('used_gb', $storage->used_gb) }}" required>
            </div>

            <div class="form-group">
                <label for="edit_raid_type_{{ $storage->storage_id }}">RAID Type</label>
                <select name="raid_type" id="edit_raid_type_{{ $storage->storage_id }}" class="form-control">
                    <option value="">None / Not Applicable</option>
                    @foreach(['RAID 0', 'RAID 1', 'RAID 5', 'RAID 6', 'RAID 10', 'Other'] as $raid)
                        <option value="{{ $raid }}" {{ old('raid_type', $storage->raid_type) === $raid ? 'selected' : '' }}>{{ $raid }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-title">ADDITIONAL INFORMATION</div>
        <div class="form-group form-group-full">
            <label for="edit_description_{{ $storage->storage_id }}">Description</label>
            <textarea name="description" id="edit_description_{{ $storage->storage_id }}" class="form-control" rows="4" placeholder="Optional storage description...">{{ old('description', $storage->description) }}</textarea>
        </div>
    </div>
</x-modals.form>
@endforeach
@endcan









{{-- =========================================================

     VIEW STORAGE MODAL

========================================================= --}}





{{-- =========================================================

     VIEW STORAGE MODAL

========================================================= --}}



{{-- VIEW STORAGE — SHARED MASTER VIEW --}}
<x-modals.view
    id="storageViewModal"
    eyebrow="VIRTUAL RESOURCES"
    title="Storage Details"
    description="Storage resource configuration and capacity details."
>
    <div class="storage-detail-content" id="storageViewContent">
        <section class="storage-detail-section">
            <div class="certificate-section-title">CORE INFORMATION</div>
            <div class="certificate-detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Storage ID</div>
                    <div class="detail-value technical-value" id="view_storage_id">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Asset Code</div>
                    <div class="detail-value technical-value" id="view_asset_code">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Asset Name</div>
                    <div class="detail-value" id="view_asset_name">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Storage Type</div>
                    <div class="detail-value" id="view_storage_type">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">RAID Type</div>
                    <div class="detail-value" id="view_raid_type">—</div>
                </div>
            </div>
        </section>

        <section class="storage-detail-section">
            <div class="certificate-section-title">CAPACITY &amp; USAGE</div>
            <div class="certificate-detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Total Capacity</div>
                    <div class="detail-value technical-value" id="view_capacity">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Used Capacity</div>
                    <div class="detail-value technical-value" id="view_used">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Available Capacity</div>
                    <div class="detail-value technical-value" id="view_available">—</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Usage</div>
                    <div class="detail-value technical-value" id="view_usage">—</div>
                </div>
            </div>
            <div class="storage-view-usage">
                <div class="storage-view-usage__label">
                    <span>Capacity utilization</span>
                    <strong id="view_usage_label">0%</strong>
                </div>
                <div class="storage-view-usage__track">
                    <div class="storage-view-usage__fill" id="view_usage_bar" style="width: 0%"></div>
                </div>
            </div>
        </section>

        <section class="storage-detail-section">
            <div class="certificate-section-title">ADDITIONAL INFORMATION</div>
            <div class="detail-item detail-item-full">
                <div class="detail-label">Description</div>
                <div class="detail-value" id="view_description">—</div>
            </div>
        </section>
    </div>
</x-modals.view>







{{-- =========================================================

     DELETE STORAGE MODAL

========================================================= --}}



@can('storage.delete')
{{-- DELETE STORAGE — SHARED MASTER CONFIRMATION --}}
<x-modals.delete
    id="storageDeleteModal"
    title="Delete Storage"
    description="Confirm that you want to permanently delete this storage resource."
    target="storageDeleteTarget"
    targetLabel="STORAGE"
    confirmText="Delete Storage"
    formId="storageDeleteForm"
   formAction="" 
    formMethod="DELETE"
>
    <div class="delete-resource-box" data-delete-target>
        <div class="delete-resource-label">STORAGE</div>
        <div id="deleteStorageCode" class="delete-resource-code">—</div>
        <div id="deleteStorageName" class="delete-resource-name">—</div>
    </div>
    <div class="delete-warning">
        <strong>Warning:</strong>
        This action will permanently delete this storage record and cannot be undone.
    </div>
</x-modals.delete>
@endcan







@endsection







{{-- =========================================================

     PAGE SCRIPTS

========================================================= --}}
{{-- =========================================================
     PAGE SCRIPTS
========================================================= --}}

@push('scripts')
    <script>
        window.storageData = @json($storages);

        window.storageRoutes = {
            store: @json(route('storage.store')),
            updateBase: @json(url('/storage')),
            deleteBase: @json(url('/storage'))
        };
    </script>

    @vite('resources/js/storage.js')
@endpush