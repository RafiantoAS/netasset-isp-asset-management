@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/storage.css') }}">
@endpush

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
    <button
        type="button"
        class="btn btn-primary"
        onclick="openStorageModal()"
    >
        + Add Storage
    </button>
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


                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        onclick="editStorage(
                                            {{ $storage->storage_id }}
                                        )"
                                    >
                                        Edit
                                    </button>


                                    <button
                                        type="button"
                                        class="action-btn action-delete"
                                        onclick="deleteStorage(
                                            {{ $storage->storage_id }}
                                        )"
                                    >
                                        Delete
                                    </button>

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

<dialog
    id="storageAddModal"
    class="modal"
>

    <div class="modal-card storage-modal-card">

        <div class="modal-header">

            <div class="modal-header-copy">

                <div class="modal-breadcrumb">
                    Virtual Resources / Storage / Add
                </div>

                <h2>
                    Add Storage
                </h2>

                <p>
                    Register a new storage resource.
                </p>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeStorageModal()"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        <div class="modal-body">

            <form
                method="POST"
                action="{{ route('storage.store') }}"
                class="modal-form"
            >

                @csrf


                <div class="form-section">

                    <div class="form-section-title">
                        CORE INFORMATION
                    </div>


                    <div class="form-grid">

                        {{-- ASSET --}}

                        <div class="form-group">

                            <label for="add_asset_id">

                                Asset

                                <span class="required">
                                    *
                                </span>

                            </label>


                            <select
                                name="asset_id"
                                id="add_asset_id"
                                class="form-control"
                                required
                            >

                                <option value="">
                                    Select asset
                                </option>

                                @foreach($assets as $asset)

                                    <option
                                        value="{{ $asset->id }}"
                                        {{ old('asset_id') == $asset->id
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        {{ $asset->asset_code }}
                                        — {{ $asset->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- STORAGE TYPE --}}

                        <div class="form-group">

                            <label for="add_storage_type">

                                Storage Type

                                <span class="required">
                                    *
                                </span>

                            </label>


                            <select
                                name="storage_type"
                                id="add_storage_type"
                                class="form-control"
                                required
                            >

                                <option value="">
                                    Select storage type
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


                        {{-- CAPACITY --}}

                        <div class="form-group">

                            <label for="add_capacity_gb">

                                Capacity (GB)

                                <span class="required">
                                    *
                                </span>

                            </label>


                            <input
                                type="number"
                                name="capacity_gb"
                                id="add_capacity_gb"
                                class="form-control"
                                min="0"
                                step="0.01"
                                placeholder="e.g. 1024"
                                value="{{ old('capacity_gb') }}"
                                required
                            >

                        </div>


                        {{-- USED --}}

                        <div class="form-group">

                            <label for="add_used_gb">

                                Used (GB)

                                <span class="required">
                                    *
                                </span>

                            </label>


                            <input
                                type="number"
                                name="used_gb"
                                id="add_used_gb"
                                class="form-control"
                                min="0"
                                step="0.01"
                                placeholder="e.g. 450"
                                value="{{ old('used_gb', 0) }}"
                                required
                            >

                        </div>


                        {{-- RAID --}}

                        <div class="form-group">

                            <label for="add_raid_type">
                                RAID Type
                            </label>


                            <select
                                name="raid_type"
                                id="add_raid_type"
                                class="form-control"
                            >

                                <option value="">
                                    None / Not Applicable
                                </option>

                                <option value="RAID 0">
                                    RAID 0
                                </option>

                                <option value="RAID 1">
                                    RAID 1
                                </option>

                                <option value="RAID 5">
                                    RAID 5
                                </option>

                                <option value="RAID 6">
                                    RAID 6
                                </option>

                                <option value="RAID 10">
                                    RAID 10
                                </option>

                                <option value="Other">
                                    Other
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <div class="form-section">

                    <div class="form-section-title">
                        ADDITIONAL INFORMATION
                    </div>


                    <div class="form-group">

                        <label for="add_description">
                            Description
                        </label>


                        <textarea
                            name="description"
                            id="add_description"
                            class="form-control"
                            rows="5"
                            placeholder="Optional storage description..."
                        >{{ old('description') }}</textarea>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeStorageModal()"
                    >
                        Cancel
                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Add Storage
                    </button>

                </div>

            </form>

        </div>

    </div>

</dialog>



{{-- =========================================================
     VIEW STORAGE MODAL
========================================================= --}}

<dialog
    id="storageViewModal"
    class="modal"
>

    <div class="modal-card storage-modal-card">

        <div class="modal-header">

            <div class="modal-header-copy">

                <div class="modal-breadcrumb">
                    Virtual Resources / Storage / View
                </div>

                <h2>
                    Storage Details
                </h2>

                <p>
                    Storage resource configuration and
                    capacity details.
                </p>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeViewStorage()"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        <div class="modal-body">

            <div
                id="storageViewContent"
                class="detail-grid"
            >
            </div>

        </div>


        <div class="modal-footer">

            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeViewStorage()"
            >
                Back
            </button>

        </div>

    </div>

</dialog>



{{-- =========================================================
     EDIT STORAGE MODALS
========================================================= --}}

@foreach($storages as $storage)

    <dialog
        id="storageEditModal{{ $storage->storage_id }}"
        class="modal"
    >

        <div class="modal-card storage-modal-card">

            <div class="modal-header">

                <div class="modal-header-copy">

                    <div class="modal-breadcrumb">
                        Virtual Resources / Storage / Edit
                    </div>

                    <h2>
                        Edit Storage
                    </h2>

                    <p>
                        Update storage resource information.
                    </p>

                </div>


                <button
                    type="button"
                    class="modal-close"
                    onclick="closeEditStorage(
                        {{ $storage->storage_id }}
                    )"
                    aria-label="Close"
                >
                    ×
                </button>

            </div>


            <div class="modal-body">

                <form
                    method="POST"
                    action="{{ route(
                        'storage.update',
                        $storage->storage_id
                    ) }}"
                    class="modal-form"
                >

                    @csrf
                    @method('PUT')


                    <div class="form-section">

                        <div class="form-section-title">
                            CORE INFORMATION
                        </div>


                        <div class="form-grid">

                            {{-- ASSET --}}

                            <div class="form-group">

                                <label>

                                    Asset

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <select
                                    name="asset_id"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        Select asset
                                    </option>

                                    @foreach($assets as $asset)

                                        <option
                                            value="{{ $asset->id }}"
                                            {{ $storage->asset_id == $asset->id
                                                ? 'selected'
                                                : ''
                                            }}
                                        >
                                            {{ $asset->asset_code }}
                                            — {{ $asset->name }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            {{-- STORAGE TYPE --}}

                            <div class="form-group">

                                <label>

                                    Storage Type

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <select
                                    name="storage_type"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        Select storage type
                                    </option>

                                    <option
                                        value="HDD"
                                        {{ $storage->storage_type === 'HDD'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        HDD
                                    </option>

                                    <option
                                        value="SSD"
                                        {{ $storage->storage_type === 'SSD'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        SSD
                                    </option>

                                    <option
                                        value="NVMe"
                                        {{ $storage->storage_type === 'NVMe'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        NVMe
                                    </option>

                                    <option
                                        value="SAS"
                                        {{ $storage->storage_type === 'SAS'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        SAS
                                    </option>

                                    <option
                                        value="SATA"
                                        {{ $storage->storage_type === 'SATA'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        SATA
                                    </option>

                                    <option
                                        value="SAN"
                                        {{ $storage->storage_type === 'SAN'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        SAN
                                    </option>

                                    <option
                                        value="NAS"
                                        {{ $storage->storage_type === 'NAS'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        NAS
                                    </option>

                                    <option
                                        value="Other"
                                        {{ $storage->storage_type === 'Other'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        Other
                                    </option>

                                </select>

                            </div>


                            {{-- CAPACITY --}}

                            <div class="form-group">

                                <label>

                                    Capacity (GB)

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="number"
                                    name="capacity_gb"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    value="{{ $storage->capacity_gb }}"
                                    required
                                >

                            </div>


                            {{-- USED --}}

                            <div class="form-group">

                                <label>

                                    Used (GB)

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="number"
                                    name="used_gb"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    value="{{ $storage->used_gb }}"
                                    required
                                >

                            </div>


                            {{-- RAID --}}

                            <div class="form-group">

                                <label>
                                    RAID Type
                                </label>


                                <select
                                    name="raid_type"
                                    class="form-control"
                                >

                                    <option
                                        value=""
                                        {{ !$storage->raid_type
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        None / Not Applicable
                                    </option>

                                    <option
                                        value="RAID 0"
                                        {{ $storage->raid_type === 'RAID 0'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        RAID 0
                                    </option>

                                    <option
                                        value="RAID 1"
                                        {{ $storage->raid_type === 'RAID 1'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        RAID 1
                                    </option>

                                    <option
                                        value="RAID 5"
                                        {{ $storage->raid_type === 'RAID 5'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        RAID 5
                                    </option>

                                    <option
                                        value="RAID 6"
                                        {{ $storage->raid_type === 'RAID 6'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        RAID 6
                                    </option>

                                    <option
                                        value="RAID 10"
                                        {{ $storage->raid_type === 'RAID 10'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        RAID 10
                                    </option>

                                    <option
                                        value="Other"
                                        {{ $storage->raid_type === 'Other'
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        Other
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>


                    <div class="form-section">

                        <div class="form-section-title">
                            ADDITIONAL INFORMATION
                        </div>


                        <div class="form-group">

                            <label>
                                Description
                            </label>


                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                                placeholder="Optional storage description..."
                            >{{ $storage->description }}</textarea>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="closeEditStorage(
                                {{ $storage->storage_id }}
                            )"
                        >
                            Cancel
                        </button>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </dialog>

@endforeach



{{-- =========================================================
     DELETE STORAGE MODAL
========================================================= --}}

<dialog
    id="storageDeleteModal"
    class="modal"
>

    <div class="modal-card storage-delete-modal-card">

        <div class="modal-header">

            <div class="modal-header-copy">

                <div class="modal-breadcrumb">
                    Virtual Resources / Storage / Delete
                </div>

                <h2>
                    Delete Storage
                </h2>

                <p>
                    Confirm that you want to permanently
                    delete this storage.
                </p>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeDeleteStorage()"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        <div class="modal-body">

            <div class="delete-section">

                <div class="delete-section-title">
                    DELETE CONFIRMATION
                </div>


                <div class="delete-resource-box">

                    <div class="delete-resource-label">
                        STORAGE
                    </div>


                    <div
                        id="deleteStorageCode"
                        class="delete-resource-code"
                    >
                        —
                    </div>


                    <div
                        id="deleteStorageName"
                        class="delete-resource-name"
                    >
                        —
                    </div>

                </div>


                <div class="delete-warning">

                    <strong>
                        Warning:
                    </strong>

                    This action will permanently delete
                    this storage record and cannot be undone.

                </div>

            </div>

        </div>


        <div class="modal-footer">

            <form
                id="storageDeleteForm"
                method="POST"
                class="delete-form"
            >

                @csrf
                @method('DELETE')


                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeDeleteStorage()"
                >
                    Cancel
                </button>


                <button
                    type="submit"
                    class="btn btn-danger"
                >
                    Delete Storage
                </button>

            </form>

        </div>

    </div>

</dialog>



@endsection



{{-- =========================================================
     PAGE SCRIPTS
========================================================= --}}

@push('scripts')

<script>

    /*
    |--------------------------------------------------------------------------
    | STORAGE DATA
    |--------------------------------------------------------------------------
    */

    const storageData = @json($storages);


    /*
    |--------------------------------------------------------------------------
    | ADD STORAGE
    |--------------------------------------------------------------------------
    */

    function openStorageModal() {

        const modal =
            document.getElementById('storageAddModal');

        if (modal) {
            modal.showModal();
        }

    }


    function closeStorageModal() {

        const modal =
            document.getElementById('storageAddModal');

        if (modal) {
            modal.close();
        }

    }


    /*
    |--------------------------------------------------------------------------
    | EDIT STORAGE
    |--------------------------------------------------------------------------
    */

    function editStorage(id) {

        const modal =
            document.getElementById(
                'storageEditModal' + id
            );

        if (modal) {
            modal.showModal();
        }

    }


    function closeEditStorage(id) {

        const modal =
            document.getElementById(
                'storageEditModal' + id
            );

        if (modal) {
            modal.close();
        }

    }


    /*
    |--------------------------------------------------------------------------
    | DELETE STORAGE
    |--------------------------------------------------------------------------
    */

    function deleteStorage(id) {

        const modal =
            document.getElementById(
                'storageDeleteModal'
            );

        const form =
            document.getElementById(
                'storageDeleteForm'
            );

        if (!modal || !form) {
            return;
        }


        const storage =
            storageData.find(
                item =>
                    Number(item.storage_id) === Number(id)
            );


        if (storage) {

            const code =
                document.getElementById(
                    'deleteStorageCode'
                );

            const name =
                document.getElementById(
                    'deleteStorageName'
                );


            if (code) {

                code.textContent =
                    storage.asset
                        ? storage.asset.asset_code
                        : '#' + storage.storage_id;

            }


            if (name) {

                name.textContent =
                    storage.asset
                        ? storage.asset.name
                        : 'Storage Resource #' +
                          storage.storage_id;

            }

        }


        form.action =
            "{{ url('/storage') }}/" + id;


        modal.showModal();

    }


    function closeDeleteStorage() {

        const modal =
            document.getElementById(
                'storageDeleteModal'
            );

        if (modal) {
            modal.close();
        }

    }


    /*
    |--------------------------------------------------------------------------
    | VIEW STORAGE
    |--------------------------------------------------------------------------
    */

    function viewStorage(id) {

        const storage =
            storageData.find(
                item =>
                    Number(item.storage_id) === Number(id)
            );


        if (!storage) {
            return;
        }


        const content =
            document.getElementById(
                'storageViewContent'
            );


        if (!content) {
            return;
        }


        const capacity =
            Number(storage.capacity_gb || 0);


        const used =
            Number(storage.used_gb || 0);


        const usage =
            capacity > 0
                ? Math.min(
                    100,
                    (used / capacity) * 100
                )
                : 0;


        const assetCode =
            storage.asset
                ? storage.asset.asset_code
                : '—';


        const assetName =
            storage.asset
                ? storage.asset.name
                : '—';


        content.innerHTML = `

            <div class="detail-section">

                <div class="detail-section-title">
                    CORE INFORMATION
                </div>


                <div class="detail-grid-inner">

                    <div class="detail-item">

                        <span class="detail-label">
                            STORAGE ID
                        </span>

                        <span class="detail-value mono-cell">
                            #${storage.storage_id}
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            ASSET CODE
                        </span>

                        <span class="detail-value mono-cell">
                            ${assetCode}
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            ASSET NAME
                        </span>

                        <span class="detail-value">
                            ${assetName}
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            STORAGE TYPE
                        </span>

                        <span class="detail-value">
                            ${storage.storage_type || '—'}
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            CAPACITY
                        </span>

                        <span class="detail-value mono-cell">
                            ${capacity.toFixed(2)} GB
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            USED
                        </span>

                        <span class="detail-value mono-cell">
                            ${used.toFixed(2)} GB
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            USAGE
                        </span>

                        <span class="detail-value mono-cell">
                            ${usage.toFixed(1)}%
                        </span>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            RAID TYPE
                        </span>

                        <span class="detail-value">
                            ${storage.raid_type || '—'}
                        </span>

                    </div>

                </div>

            </div>


            <div class="detail-section">

                <div class="detail-section-title">
                    ADDITIONAL INFORMATION
                </div>


                <div class="detail-item detail-item-full">

                    <span class="detail-label">
                        DESCRIPTION
                    </span>

                    <span class="detail-value">
                        ${storage.description || '—'}
                    </span>

                </div>

            </div>

        `;


        const modal =
            document.getElementById(
                'storageViewModal'
            );


        if (modal) {
            modal.showModal();
        }

    }


    function closeViewStorage() {

        const modal =
            document.getElementById(
                'storageViewModal'
            );

        if (modal) {
            modal.close();
        }

    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH + TYPE FILTER
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const searchInput =
                document.getElementById(
                    'storageSearch'
                );


            const typeFilter =
                document.getElementById(
                    'storageTypeFilter'
                );


            const table =
                document.getElementById(
                    'storageTable'
                );


            const noResultsRow =
                document.getElementById(
                    'storageNoResultsRow'
                );


            if (
                !searchInput ||
                !typeFilter ||
                !table
            ) {
                return;
            }


            function filterStorageTable() {

                const query =
                    searchInput.value
                        .toLowerCase()
                        .trim();


                const selectedType =
                    typeFilter.value
                        .toLowerCase()
                        .trim();


                const rows =
                    table.querySelectorAll(
                        'tbody tr[data-storage-type]'
                    );


                let visibleRows = 0;


                rows.forEach(
                    function (row) {

                        const rowType =
                            (
                                row.dataset.storageType ||
                                ''
                            )
                                .toLowerCase();


                        const rowSearch =
                            (
                                row.dataset.storageSearch ||
                                row.textContent ||
                                ''
                            )
                                .toLowerCase();


                        const matchesSearch =
                            !query ||
                            rowSearch.includes(query);


                        const matchesType =
                            !selectedType ||
                            rowType === selectedType;


                        const visible =
                            matchesSearch &&
                            matchesType;


                        row.style.display =
                            visible
                                ? ''
                                : 'none';


                        if (visible) {
                            visibleRows++;
                        }

                    }
                );


                if (noResultsRow) {

                    noResultsRow.style.display =
                        visibleRows === 0
                            ? ''
                            : 'none';

                }

            }


            searchInput.addEventListener(
                'input',
                filterStorageTable
            );


            typeFilter.addEventListener(
                'change',
                filterStorageTable
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | MODAL BACKDROP CLOSE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function (event) {

            const modals =
                document.querySelectorAll(
                    'dialog.modal'
                );


            modals.forEach(
                function (modal) {

                    if (
                        event.target !== modal
                    ) {
                        return;
                    }


                    const rect =
                        modal.getBoundingClientRect();


                    const clickedInside =
                        event.clientX >= rect.left &&
                        event.clientX <= rect.right &&
                        event.clientY >= rect.top &&
                        event.clientY <= rect.bottom;


                    if (!clickedInside) {
                        modal.close();
                    }

                }
            );

        }
    );

</script>

@endpush
